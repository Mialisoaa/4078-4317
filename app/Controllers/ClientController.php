<?php

namespace App\Controllers;

use App\Models\ClientModel;
use App\Models\TransactionModel;
use App\Models\PrefixModel;
use App\Models\FeeScaleModel;

class ClientController extends BaseController
{
    // Responds to GET: http://localhost:8080/client-controller
    public function getIndex()
    {
        // Redirect to dashboard if already authenticated
        if (session()->get('client_user')) {
            return redirect()->to('client-controller/dashboard');
        }
        return view('client/login');
    }

    // Responds to POST: http://localhost:8080/client-controller/auth
    public function postAuth()
    {
        $phone = $this->request->getPost('phone_number');
        if (empty($phone)) {
            return redirect()->back()->with('error', 'Numéro de téléphone obligatoire.');
        }

        // Exact 3-character carrier prefix validation check
        $sub = substr($phone, 0, 3);
        $prefixModel = new PrefixModel();
        if (!$prefixModel->where('prefix', $sub)->first()) {
            return redirect()->back()->with('error', 'Opérateur non valide pour ce numéro.');
        }

        $clientModel = new ClientModel();
        $user = $clientModel->where('phone_number', $phone)->first();

        // Automatic instant registration if phone layout is valid
        if (!$user) {
            $clientModel->insert([
                'phone_number' => $phone,
                'balance'      => 0.0
            ]);
            $user = $clientModel->where('phone_number', $phone)->first();
        }

        session()->set('client_user', $user);
        return redirect()->to('client-controller/dashboard');
    }

    // Responds to GET: http://localhost:8080/client-controller/dashboard
    public function getDashboard()
    {
        if (!session()->get('client_user')) {
            return redirect()->to('client-controller');
        }

        $clientModel = new ClientModel();
        $transModel  = new TransactionModel();

        $sessionUser = session()->get('client_user');
        $data['client'] = $clientModel->find($sessionUser['id']);

        // Fetch operations ledger
        $data['history'] = $transModel->where('client_id', $sessionUser['id'])
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('client/dashboard', $data);
    }

    // Responds to POST: http://localhost:8080/client-controller/transaction
    public function postTransaction()
    {
        if (!session()->get('client_user')) {
            return redirect()->to('client-controller');
        }

        $sessionUser = session()->get('client_user');
        $type        = $this->request->getPost('type');
        $amount      = (float)$this->request->getPost('amount');

        $clientModel = new ClientModel();
        $feeModel    = new FeeScaleModel();
        $transModel  = new TransactionModel();

        $client = $clientModel->find($sessionUser['id']);
        $fee    = 0.0;

        if ($amount <= 0) {
            return redirect()->back()->with('error', 'Le montant doit être supérieur à 0 Ar.');
        }

        // Tiered fee rule validation logic processing
        if ($type === 'retrait' || $type === 'transfert') {
            $rule = $feeModel->where('type', $type)
                ->where('min_amount <=', $amount)
                ->where('max_amount >=', $amount)
                ->first();

            $fee = $rule ? (float)$rule['fee'] : 0.0;

            if ($client['balance'] < ($amount + $fee)) {
                return redirect()->back()->with('error', 'Solde insuffisant. (Frais requis: ' . number_format($fee) . ' Ar).');
            }
        }

        // Ledger Entry execution blocks
        if ($type === 'depot') {
            $clientModel->update($client['id'], ['balance' => $client['balance'] + $amount]);
        } elseif ($type === 'retrait') {
            $clientModel->update($client['id'], ['balance' => $client['balance'] - ($amount + $fee)]);
        } elseif ($type === 'transfert') {
            $receiverPhone = $this->request->getPost('receiver_phone');
            if ($receiverPhone === $client['phone_number']) {
                return redirect()->back()->with('error', 'Impossible d\'envoyer vers votre propre numéro.');
            }

            $receiver = $clientModel->where('phone_number', $receiverPhone)->first();
            if (!$receiver) {
                return redirect()->back()->with('error', 'Numéro destinataire introuvable.');
            }

            // Sync structural relational tables
            $clientModel->update($client['id'], ['balance' => $client['balance'] - ($amount + $fee)]);
            $clientModel->update($receiver['id'], ['balance' => $receiver['balance'] + $amount]);
        }

        // Inside app/Controllers/ClientController.php -> postTransaction() method
        if ($type === 'transfert') {
            $receiverPhone = $this->request->getPost('receiver_phone');
            $destPrefix    = substr($receiverPhone, 0, 3);

            $prefixModel = new PrefixModel();
            $targetNetwork = $prefixModel->where('prefix', $destPrefix)->first();

            if (!$targetNetwork) {
                return redirect()->back()->with('error', 'Opérateur destinataire non supporté.');
            }

            $extCommission = 0.0;
            // If target network is a competitor (is_own == 0), extract penalty percentage
            if ((int)$targetNetwork['is_own'] === 0) {
                $db = \Config\Database::connect();
                $setting = $db->table('settings')->where('key', 'external_transfer_commission_pct')->get()->getRowArray();
                $pct = $setting ? (float)$setting['value'] : 0.0;

                // Calculate competitor percentage fee
                $extCommission = $amount * ($pct / 100);
            }

            // Calculate your standard tiered fee from scale parameters
            $rule = $feeModel->where('type', 'transfert')
                ->where('min_amount <=', $amount)
                ->where('max_amount >=', $amount)
                ->first();
            $yourFee = $rule ? (float)$rule['fee'] : 0.0;

            // Check if client can afford the transaction + your fee + external network commission
            $totalDeduction = $amount + $yourFee + $extCommission;
            if ($client['balance'] < $totalDeduction) {
                return redirect()->back()->with('error', 'Solde insuffisant. Requis: ' . number_format($totalDeduction) . ' Ar (Frais inclus).');
            }

            // Process double-entry balance modifications
            $receiver = $clientModel->where('phone_number', $receiverPhone)->first();
            $clientModel->update($client['id'], ['balance' => $client['balance'] - $totalDeduction]);
            $clientModel->update($receiver['id'], ['balance' => $receiver['balance'] + $amount]);

            // Save transactional audit entries
            $transModel->insert([
                'client_id'           => $client['id'],
                'type'                => 'transfert',
                'amount'              => $amount,
                'fee'                 => $yourFee, // Goes to YOUR CA box
                'external_commission' => $extCommission, // Logged separately for competing operator
                'related_phone'       => $receiverPhone
            ]);
        }


        // Add history record log
        $transModel->insert([
            'client_id'     => $client['id'],
            'type'          => $type,
            'amount'        => $amount,
            'fee'           => $fee,
            'related_phone' => $this->request->getPost('receiver_phone') ?: null
        ]);

        return redirect()->to('client-controller/dashboard')->with('success', 'Opération validée.');
    }

    // Responds to GET: http://localhost:8080/client-controller/logout
    public function getLogout()
    {
        session()->destroy();
        return redirect()->to('client-controller');
    }
}

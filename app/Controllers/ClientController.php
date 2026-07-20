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
        if ($type === 'retrait') {
            $rule = $feeModel->where('type', 'retrait')
                ->where('min_amount <=', $amount)
                ->where('max_amount >=', $amount)
                ->first();
            $fee = $rule ? (float)$rule['fee'] : 0.0;
        }

        // Ledger Entry execution blocks
        if ($type === 'depot') {
            $clientModel->update($client['id'], ['balance' => $client['balance'] + $amount]);
        } elseif ($type === 'retrait') {
            // --- Option : inclure les frais dans le montant ---
            $includeFee = $this->request->getPost('include_fee') == '1';
            if ($includeFee) {
                // Le montant saisi inclut deja les frais : debit = amount, net = amount - fee
                if ($client['balance'] < $amount) {
                    return redirect()->back()->with('error', 'Solde insuffisant. (Frais inclus: ' . number_format($fee) . ' Ar).');
                }
                $debit  = $amount;
                $netOut = $amount - $fee;
            } else {
                // Comportement classique : frais en plus
                if ($client['balance'] < ($amount + $fee)) {
                    return redirect()->back()->with('error', 'Solde insuffisant. (Frais requis: ' . number_format($fee) . ' Ar).');
                }
                $debit  = $amount + $fee;
                $netOut = $amount;
            }
            $clientModel->update($client['id'], ['balance' => $client['balance'] - $debit]);
            $transModel->insert([
                'client_id'     => $client['id'],
                'type'          => 'retrait',
                'amount'        => $netOut,
                'fee'           => $fee,
                'related_phone' => null
            ]);
            return redirect()->to('client-controller/dashboard')->with('success', 'Retrait valide. Net : ' . number_format($netOut) . ' Ar.');
        }

        // --- TRANSFERT : simple ou multiple ---
        if ($type === 'transfert') {
            $receiverPhones = $this->request->getPost('receiver_phones');
            if (!is_array($receiverPhones)) {
                $receiverPhones = [$receiverPhones];
            }
            $receiverPhones = array_values(array_filter(array_map('trim', $receiverPhones)));

            if (empty($receiverPhones)) {
                return redirect()->back()->with('error', 'Veuillez saisir au moins un numéro destinataire.');
            }

            $nbReceivers       = count($receiverPhones);
            $amountPerReceiver = (int)floor($amount / $nbReceivers);

            if ($amountPerReceiver <= 0) {
                return redirect()->back()->with('error', 'Le montant divisé par destinataire est trop faible.');
            }

            // Valider et calculer les frais (sur le montant total)
            $prefixModel = new PrefixModel();
            $receivers   = [];

            foreach ($receiverPhones as $phone) {
                if ($phone === $client['phone_number']) {
                    return redirect()->back()->with('error', 'Impossible d\'envoyer vers votre propre numéro (' . esc($phone) . ').');
                }
                $receiver = $clientModel->where('phone_number', $phone)->first();
                if (!$receiver) {
                    return redirect()->back()->with('error', 'Numéro destinataire introuvable : ' . esc($phone) . '.');
                }
                $receivers[] = ['model' => $receiver, 'phone' => $phone];
            }

            // Calculer frais + commission externe sur le premier destinataire (ou le lot)
            $destPrefix    = substr($receiverPhones[0], 0, 3);
            $targetNetwork = $prefixModel->where('prefix', $destPrefix)->first();

            if (!$targetNetwork) {
                return redirect()->back()->with('error', 'Opérateur destinataire non supporté.');
            }

            $extCommission = 0.0;
            if ((int)$targetNetwork['is_own'] === 0) {
                $db      = \Config\Database::connect();
                $setting = $db->table('settings')->where('key', 'external_transfer_commission_pct')->get()->getRowArray();
                $pct     = $setting ? (float)$setting['value'] : 0.0;
                $extCommission = $amount * ($pct / 100);
            }

            $rule    = $feeModel->where('type', 'transfert')->where('min_amount <=', $amount)->where('max_amount >=', $amount)->first();
            $yourFee = $rule ? (float)$rule['fee'] : 0.0;

            $totalDeduction = $amount + $yourFee + $extCommission;
            if ($client['balance'] < $totalDeduction) {
                return redirect()->back()->with('error', 'Solde insuffisant. Requis : ' . number_format($totalDeduction) . ' Ar (frais inclus).');
            }

            // Débiter l\'expéditeur une seule fois
            $clientModel->update($client['id'], ['balance' => $client['balance'] - $totalDeduction]);

            // Créditer chaque destinataire
            foreach ($receivers as $entry) {
                $recv = $clientModel->find($entry['model']['id']);
                $clientModel->update($recv['id'], ['balance' => $recv['balance'] + $amountPerReceiver]);

                $transModel->insert([
                    'client_id'           => $client['id'],
                    'type'                => 'transfert',
                    'amount'              => $amountPerReceiver,
                    'fee'                 => ($nbReceivers === 1) ? $yourFee : 0.0,
                    'external_commission' => ($nbReceivers === 1) ? $extCommission : 0.0,
                    'related_phone'       => $entry['phone']
                ]);
            }

            // Si multiple, enregistrer les frais en ligne séparée
            if ($nbReceivers > 1 && ($yourFee + $extCommission) > 0) {
                $transModel->insert([
                    'client_id'           => $client['id'],
                    'type'                => 'transfert',
                    'amount'              => 0,
                    'fee'                 => $yourFee,
                    'external_commission' => $extCommission,
                    'related_phone'       => 'FRAIS (' . $nbReceivers . ' dest.)'
                ]);
            }

            $msg = $nbReceivers === 1
                ? 'Transfert de ' . number_format($amountPerReceiver) . ' Ar vers ' . esc($receiverPhones[0]) . ' validé.'
                : 'Transfert multiple : ' . number_format($amountPerReceiver) . ' Ar × ' . $nbReceivers . ' destinataires validé.';

            return redirect()->to('client-controller/dashboard')->with('success', $msg);
        }

        // Dépôt : enregistrement
        $transModel->insert([
            'client_id'     => $client['id'],
            'type'          => $type,
            'amount'        => $amount,
            'fee'           => 0.0,
            'related_phone' => null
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

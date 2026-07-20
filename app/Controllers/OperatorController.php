<?php

namespace App\Controllers;

use App\Models\PrefixModel;
use App\Models\FeeScaleModel;
use App\Models\ClientModel;
use App\Models\TransactionModel;

class OperatorController extends BaseController
{
    public function getIndex() {
        $prefixModel = new PrefixModel();
        $feeModel    = new FeeScaleModel();
        $clientModel = new ClientModel();
        $transModel  = new TransactionModel();
        $db          = \Config\Database::connect();

        $data['prefixes'] = $prefixModel->findAll();
        $data['fees']     = $feeModel->findAll();
        $data['clients']  = $clientModel->findAll();
        
        $setting = $db->table('settings')->where('key', 'external_transfer_commission_pct')->get()->getRowArray();
        $data['external_commission_pct'] = $setting ? (float)$setting['value'] : 0.0;

        $data['total_withdrawal_fees'] = $transModel->where('type', 'retrait')->selectSum('fee')->first()['fee'] ?? 0;
        $data['total_transfer_fees']   = $transModel->where('type', 'transfert')->selectSum('fee')->first()['fee'] ?? 0;
        $data['total_revenue']         = $data['total_withdrawal_fees'] + $data['total_transfer_fees'];

        $data['total_paid_out_commissions'] = $transModel->selectSum('external_commission')->first()['external_commission'] ?? 0;

        return view('operator/dashboard', $data);
    }

    public function postUpdateSettings() {
        $db  = \Config\Database::connect();
        $pct = $this->request->getPost('external_transfer_commission_pct');
        
        if ($pct !== null) {
            $db->table('settings')->where('key', 'external_transfer_commission_pct')->update(['value' => (float)$pct]);
        }
        return redirect()->to('operator-controller');
    }

    public function postAddPrefix()
    {
        $prefixModel = new PrefixModel();
        $prefix = $this->request->getPost('prefix');
        $isOwn = (int)$this->request->getPost('is_own');

        if (!empty($prefix)) {
            $existing = $prefixModel->where('prefix', $prefix)->first();

            if (!$existing) {
                $prefixModel->insert([
                    'prefix' => $prefix,
                    'is_own' => $isOwn
                ]);
            }
        }

        return redirect()->to('operator-controller');
    }


    public function postUpdateFee()
    {
        $feeModel = new FeeScaleModel();
        $id = $this->request->getPost('id');
        $fee = $this->request->getPost('fee');

        if (!empty($id) && !empty($fee)) {
            $feeModel->update($id, ['fee' => (float)$fee]);
        }

        return redirect()->to('operator-controller');
    }
}

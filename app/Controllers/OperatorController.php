<?php

namespace App\Controllers;

use App\Models\PrefixModel;
use App\Models\FeeScaleModel;
use App\Models\ClientModel;
use App\Models\TransactionModel;

class OperatorController extends BaseController
{
    public function getIndex()
    {
        $prefixModel = new PrefixModel();
        $feeModel = new FeeScaleModel();
        $clientModel = new ClientModel();
        $transModel = new TransactionModel();

        $data['prefixes'] = $prefixModel->findAll();
        $data['fees'] = $feeModel->findAll();
        $data['clients'] = $clientModel->findAll();

        $data['total_withdrawal_fees'] = $transModel->where('type', 'retrait')->selectSum('fee')->first()['fee'] ?? 0;
        $data['total_transfer_fees'] = $transModel->where('type', 'transfert')->selectSum('fee')->first()['fee'] ?? 0;
        $data['total_revenue'] = $data['total_withdrawal_fees'] + $data['total_transfer_fees'];

        return view('operator/dashboard', $data);
    }

    public function postAddPrefix()
    {
        $prefixModel = new PrefixModel();
        $prefix = $this->request->getPost('prefix');

        if (!empty($prefix)) {
            $prefixModel->insert(['prefix' => $prefix]);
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

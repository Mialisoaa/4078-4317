<?php

namespace App\Controllers;

use App\Models\ClientModel;
use App\Models\BaremeFraisModel;
use App\Models\TransactionModel;

/**
 * Espace client - Mobile Money
 *
 * Compatible avec Auto Routing (Improved) de CodeIgniter 4.
 *
 * URLs :
 * GET  /client/login
 * POST /client/login
 * GET  /client/dashboard
 * GET  /client/depot
 * POST /client/depot
 * GET  /client/retrait
 * POST /client/retrait
 * GET  /client/transfert
 * POST /client/transfert
 * GET  /client/historique
 * GET  /client/logout
 */
class Client extends BaseController
{
    private const TYPE_DEPOT = 1;
    private const TYPE_RETRAIT = 2;
    private const TYPE_TRANSFERT = 3;


    protected ClientModel $clientModel;
    protected BaremeFraisModel $baremeModel;
    protected TransactionModel $transactionModel;


    public function __construct()
    {
        $this->clientModel = new ClientModel();
        $this->baremeModel = new BaremeFraisModel();
        $this->transactionModel = new TransactionModel();
    }


    private function checkSession()
    {
        if (!session()->get('client_id')) {
            return redirect()->to('/client/login');
        }

        return null;
    }


    // ================= LOGIN =================


    public function getIndex()
    {
        if(session()->get('client_id')){
            return redirect()->to('/client/dashboard');
        }

        return redirect()->to('/client/login');
    }


    public function getLogin()
    {
        if(session()->get('client_id')){
            return redirect()->to('/client/dashboard');
        }

        return view('client/login');
    }


    public function postLogin()
    {
        $rules = [
            'telephone'=>'required|min_length[7]|max_length[20]'
        ];


        if(!$this->validate($rules)){

            return redirect()
                ->to('/client/login')
                ->withInput()
                ->with('errors',$this->validator->getErrors());
        }


        $telephone = preg_replace(
            '/[^0-9+]/',
            '',
            $this->request->getPost('telephone')
        );


        $client = $this->clientModel
            ->findByTelephone($telephone);



        if(!$client){

            return redirect()
                ->to('/client/login')
                ->withInput()
                ->with(
                    'error',
                    "Numéro introuvable."
                );
        }


        session()->set([
            'client_id'=>$client['id'],
            'client_nom'=>$client['nom'],
            'client_telephone'=>$client['telephone']
        ]);


        return redirect()->to('/client/dashboard');
    }



    public function getLogout()
    {
        session()->destroy();

        return redirect()
            ->to('/client/login')
            ->with('message','Déconnexion réussie.');
    }



    // ================= DASHBOARD =================


    public function getDashboard()
    {

        if($redirect=$this->checkSession()){
            return $redirect;
        }


        $client = $this->clientModel
            ->find(session()->get('client_id'));


        if(!$client){

            session()->destroy();

            return redirect()
                ->to('/client/login');
        }


        return view(
            'client/dashboard',
            [
                'client'=>$client
            ]
        );
    }




    // ================= DEPOT =================


    public function getDepot()
    {
        if($redirect=$this->checkSession()){
            return $redirect;
        }


        return view('client/depot');
    }




    public function postDepot()
    {

        if($redirect=$this->checkSession()){
            return $redirect;
        }


        $montant = (float)$this->request->getPost('montant');


        if($montant<=0){

            return redirect()
                ->back()
                ->with('error','Montant invalide.');
        }


        $clientId=session()->get('client_id');


        $client=$this->clientModel->find($clientId);


        $soldeAvant=$client['solde'];


        $this->clientModel
            ->crediter(
                $clientId,
                $montant
            );


        $this->transactionModel->insert([

            'reference'=>uniqid('DEP'),

            'client_id'=>$clientId,

            'type_operation_id'=>self::TYPE_DEPOT,

            'sens'=>'credit',

            'montant'=>$montant,

            'frais'=>0,

            'solde_avant'=>$soldeAvant,

            'solde_apres'=>$soldeAvant+$montant

        ]);



        return redirect()
            ->to('/client/dashboard')
            ->with(
                'message',
                'Dépôt effectué avec succès.'
            );
    }




    // ================= RETRAIT =================


    public function getRetrait()
    {
        if($redirect=$this->checkSession()){
            return $redirect;
        }

        return view('client/retrait');
    }



    public function postRetrait()
    {

        if($redirect=$this->checkSession()){
            return $redirect;
        }


        $clientId=session()->get('client_id');


        $montant=(float)$this->request->getPost('montant');


        $client=$this->clientModel->find($clientId);



        $frais=$this->baremeModel
            ->getFrais(
                self::TYPE_RETRAIT,
                $montant
            );


        $total=$montant+$frais;



        if($client['solde']<$total){

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Solde insuffisant.'
                );
        }



        $avant=$client['solde'];


        $this->clientModel
            ->debiter(
                $clientId,
                $total
            );



        $this->transactionModel->insert([

            'reference'=>uniqid('RET'),

            'client_id'=>$clientId,

            'type_operation_id'=>self::TYPE_RETRAIT,

            'sens'=>'debit',

            'montant'=>$montant,

            'frais'=>$frais,

            'solde_avant'=>$avant,

            'solde_apres'=>$avant-$total

        ]);



        return redirect()
            ->to('/client/dashboard')
            ->with(
                'message',
                'Retrait effectué.'
            );
    }

}
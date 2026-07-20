<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table         = 'transactions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false; // created_at géré par défaut SQLite (CURRENT_TIMESTAMP)
    protected $allowedFields = [
        'reference',
        'client_id',
        'type_operation_id',
        'sens',
        'montant',
        'frais',
        'solde_avant',
        'solde_apres',
        'contrepartie_telephone',
    ];

    /**
     * Historique d'un client, du plus récent au plus ancien,
     * avec le libellé du type d'opération joint.
     */
    public function historiqueClient(int $clientId)
    {
        return $this->select('transactions.*, types_operation.libelle as type_libelle')
            ->join('types_operation', 'types_operation.id = transactions.type_operation_id')
            ->where('transactions.client_id', $clientId)
            ->orderBy('transactions.id', 'DESC')
            ->findAll();
    }
}

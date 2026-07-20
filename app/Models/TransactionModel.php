<?php namespace App\Models;
use CodeIgniter\Model;

class TransactionModel extends Model {
    protected $table            = 'transactions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['client_id', 'type', 'amount', 'fee', 'external_commission', 'related_phone', 'created_at'];
}

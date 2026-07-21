<?php

namespace App\Models;

use CodeIgniter\Model;

class EpargneMdel extends Model
{
    protected $table            = 'epargne';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['client_id', 'value', 'montant'];
}
<?php

namespace App\Models;

use CodeIgniter\Model;

class BaremeFraisModel extends Model
{
    protected $table         = 'baremes_frais';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['type_operation_id', 'montant_min', 'montant_max', 'frais'];

    /**
     * Retourne le frais applicable pour un montant et un type d'opération donnés.
     * Retourne 0 si aucune tranche ne correspond (ex: dépôt, ou montant hors barème).
     */
    public function getFrais(int $typeOperationId, float $montant): float
    {
        $ligne = $this->where('type_operation_id', $typeOperationId)
            ->where('montant_min <=', $montant)
            ->where('montant_max >=', $montant)
            ->first();

        return $ligne ? (float) $ligne['frais'] : 0.0;
    }
}

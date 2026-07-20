<?php

namespace App\Models;

use CodeIgniter\Model;

class ClientModel extends Model
{
    protected $table            = 'clients';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['nom', 'telephone', 'solde'];

    public function findByTelephone(string $telephone): ?array
    {
        return $this->where('telephone', $telephone)->first();
    }

    /**
     * Crédite le compte (dépôt ou réception de transfert).
     */
    public function crediter(int $clientId, float $montant): void
    {
        $client = $this->find($clientId);
        $nouveauSolde = $client['solde'] + $montant;
        $this->update($clientId, ['solde' => $nouveauSolde]);
    }

    /**
     * Débite le compte (retrait ou envoi de transfert).
     * Lève une exception si le solde est insuffisant.
     */
    public function debiter(int $clientId, float $montant): void
    {
        $client = $this->find($clientId);
        if ($client['solde'] < $montant) {
            throw new \RuntimeException('Solde insuffisant.');
        }
        $nouveauSolde = $client['solde'] - $montant;
        $this->update($clientId, ['solde' => $nouveauSolde]);
    }
}

<?php
namespace App\Models;

class CompteEpargne extends Compte
{
    private float $tauxInteret;

    public function __construct(
        string $numeroCompte,
        float $solde,
        int $clientId,
        float $tauxInteret = 1.5,
        ?int $id = null,
        ?string $dateOuverture = null
    ) {
        parent::__construct($numeroCompte, $solde, 'epargne', $clientId, $id, $dateOuverture);
        $this->tauxInteret = $tauxInteret;
    }

    public function getTauxInteret(): float
    {
        return $this->tauxInteret;
    }

    public function deposer(float $montant): float
    {
        // Pas de frais pour les comptes épargne
        $this->crediter($montant);
        return $montant;
    }

    public function retirer(float $montant): float
    {
        if ($montant <= 0) {
            throw new \InvalidArgumentException("Le montant doit être positif");
        }

        if ($montant > $this->solde) {
            throw new \Exception("Fonds insuffisants. Solde disponible: " . $this->solde);
        }
        
        $this->debiter($montant);
        return $montant;
    }

    public function calculerInteret(): float
    {
        return $this->solde * ($this->tauxInteret / 100);
    }

    public function toArray(): array
    {
        $data = parent::toArray();
        $data['taux_interet'] = $this->tauxInteret;
        return $data;
    }
}
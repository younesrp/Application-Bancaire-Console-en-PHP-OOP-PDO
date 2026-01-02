<?php
namespace App\Models;

class CompteCourant extends Compte
{
    private float $limiteDecouvert;

    public function __construct(
        string $numeroCompte,
        float $solde,
        int $clientId,
        float $limiteDecouvert = 500.0,
        ?int $id = null,
        ?string $dateOuverture = null
    ) {
        parent::__construct($numeroCompte, $solde, 'courant', $clientId, $id, $dateOuverture);
        $this->limiteDecouvert = $limiteDecouvert;
    }

    public function getLimiteDecouvert(): float
    {
        return $this->limiteDecouvert;
    }

    public function deposer(float $montant): float
    {
        $frais = 1.0; // Frais fixe de 1$ pour dépôt
        $montantNet = $montant - $frais;
        
        if ($montantNet <= 0) {
            throw new \InvalidArgumentException("Le montant doit être supérieur aux frais (1$)");
        }
        
        $this->crediter($montantNet);
        return $montantNet;
    }

    public function retirer(float $montant): float
    {
        if ($montant <= 0) {
            throw new \InvalidArgumentException("Le montant doit être positif");
        }

        $nouveauSolde = $this->solde - $montant;
        
        if ($nouveauSolde < -$this->limiteDecouvert) {
            throw new \Exception("Découvert dépassé. Limite: " . $this->limiteDecouvert);
        }
        
        $this->debiter($montant);
        return $montant;
    }

    public function toArray(): array
    {
        $data = parent::toArray();
        $data['limite_decouvert'] = $this->limiteDecouvert;
        return $data;
    }
}
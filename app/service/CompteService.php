<?php
namespace App\Services;

use App\Models\CompteCourant;
use App\Models\CompteEpargne;
use App\Repositories\CompteRepository;

class CompteService
{
    private CompteRepository $compteRepository;

    public function __construct()
    {
        $this->compteRepository = new CompteRepository();
    }

    public function creerCompte(
        string $typeCompte,
        int $clientId,
        float $soldeInitial = 0.0,
        float $parametreSupplementaire = null
    ): \App\Models\Compte {
        // Générer un numéro de compte unique
        $numeroCompte = $this->genererNumeroCompte($typeCompte);
        
        if ($typeCompte === 'courant') {
            $limiteDecouvert = $parametreSupplementaire ?? 500.0;
            $compte = new CompteCourant($numeroCompte, $soldeInitial, $clientId, $limiteDecouvert);
        } elseif ($typeCompte === 'epargne') {
            $tauxInteret = $parametreSupplementaire ?? 1.5;
            $compte = new CompteEpargne($numeroCompte, $soldeInitial, $clientId, $tauxInteret);
        } else {
            throw new \Exception("Type de compte invalide");
        }

        $compteCree = $this->compteRepository->create($compte);
        
        if (!$compteCree) {
            throw new \Exception("Erreur lors de la création du compte");
        }
        
        return $compteCree;
    }

    public function listerComptes(): array
    {
        return $this->compteRepository->findAll();
    }

    public function obtenirCompte(int $id): ?\App\Models\Compte
    {
        return $this->compteRepository->find($id);
    }

    public function obtenirCompteParNumero(string $numero): ?\App\Models\Compte
    {
        return $this->compteRepository->findByNumero($numero);
    }

    public function supprimerCompte(int $id): bool
    {
        // Vérifier si le solde est à zéro
        if (!$this->compteRepository->isSoldeZero($id)) {
            throw new \Exception("Impossible de supprimer un compte avec un solde non nul");
        }

        return $this->compteRepository->delete($id);
    }

    private function genererNumeroCompte(string $type): string
    {
        $prefix = $type === 'courant' ? 'CC' : 'CE';
        $numero = date('Ymd') . rand(1000, 9999);
        
        // Vérifier l'unicité
        $compteExistant = $this->compteRepository->findByNumero($prefix . $numero);
        
        if ($compteExistant) {
            return $this->genererNumeroCompte($type); // Régénérer si existe déjà
        }
        
        return $prefix . $numero;
    }
}
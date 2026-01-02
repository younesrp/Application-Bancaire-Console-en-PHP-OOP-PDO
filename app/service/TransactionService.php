<?php
namespace App\Services;

use App\Core\Database;
use App\Models\Transaction;
use App\Repositories\CompteRepository;
use App\Repositories\TransactionRepository;

class TransactionService
{
    private TransactionRepository $transactionRepository;
    private CompteRepository $compteRepository;
    private Database $database;

    public function __construct()
    {
        $this->transactionRepository = new TransactionRepository();
        $this->compteRepository = new CompteRepository();
        $this->database = Database::getInstance();
    }

    public function effectuerDepot(int $compteId, float $montant, string $description = ''): array
    {
        $this->database->beginTransaction();
        
        try {
            // Récupérer le compte
            $compte = $this->compteRepository->find($compteId);
            
            if (!$compte) {
                throw new \Exception("Compte non trouvé");
            }
            
            // Effectuer le dépôt selon le type de compte
            $montantNet = $compte->deposer($montant);
            
            // Mettre à jour le solde dans la base
            $this->compteRepository->updateSolde($compteId, $compte->getSolde());
            
            // Créer la transaction de dépôt
            $transactionDepot = new Transaction(
                'depot',
                $montant,
                $compteId,
                $description ?: "Dépôt de {$montant}"
            );
            
            $this->transactionRepository->create($transactionDepot);
            
            // Si c'est un compte courant, créer une transaction pour les frais
            if ($compte->getTypeCompte() === 'courant' && $montantNet < $montant) {
                $frais = $montant - $montantNet;
                $transactionFrais = new Transaction(
                    'frais',
                    $frais,
                    $compteId,
                    "Frais de dépôt"
                );
                
                $this->transactionRepository->create($transactionFrais);
            }
            
            $this->database->commit();
            
            return [
                'success' => true,
                'montant_depose' => $montant,
                'montant_net' => $montantNet,
                'nouveau_solde' => $compte->getSolde(),
                'frais' => $compte->getTypeCompte() === 'courant' ? 1.0 : 0.0
            ];
            
        } catch (\Exception $e) {
            $this->database->rollBack();
            throw $e;
        }
    }

    public function effectuerRetrait(int $compteId, float $montant, string $description = ''): array
    {
        $this->database->beginTransaction();
        
        try {
            // Récupérer le compte
            $compte = $this->compteRepository->find($compteId);
            
            if (!$compte) {
                throw new \Exception("Compte non trouvé");
            }
            
            // Effectuer le retrait selon le type de compte
            $montantRetire = $compte->retirer($montant);
            
            // Mettre à jour le solde dans la base
            $this->compteRepository->updateSolde($compteId, $compte->getSolde());
            
            // Créer la transaction
            $transaction = new Transaction(
                'retrait',
                $montantRetire,
                $compteId,
                $description ?: "Retrait de {$montantRetire}"
            );
            
            $this->transactionRepository->create($transaction);
            
            $this->database->commit();
            
            return [
                'success' => true,
                'montant_retire' => $montantRetire,
                'nouveau_solde' => $compte->getSolde()
            ];
            
        } catch (\Exception $e) {
            $this->database->rollBack();
            throw $e;
        }
    }

    public function obtenirHistorique(int $compteId): array
    {
        return $this->transactionRepository->findByCompte($compteId);
    }

    public function obtenirSolde(int $compteId): float
    {
        return $this->transactionRepository->getSoldeCompte($compteId);
    }
}
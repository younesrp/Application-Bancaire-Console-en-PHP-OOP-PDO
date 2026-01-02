<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Transaction;
use PDO;

class TransactionRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create(Transaction $transaction): ?Transaction
    {
        $sql = "INSERT INTO transactions (type_operation, montant, date_operation, compte_id, description) 
                VALUES (:type, :montant, :date, :compte_id, :description)";
        
        $stmt = $this->db->prepare($sql);
        
        $success = $stmt->execute([
            ':type' => $transaction->getTypeOperation(),
            ':montant' => $transaction->getMontant(),
            ':date' => $transaction->getDateOperation(),
            ':compte_id' => $transaction->getCompteId(),
            ':description' => $transaction->getDescription()
        ]);

        if ($success) {
            $transaction = new Transaction(
                $transaction->getTypeOperation(),
                $transaction->getMontant(),
                $transaction->getCompteId(),
                $transaction->getDescription(),
                $this->db->lastInsertId(),
                $transaction->getDateOperation()
            );
            return $transaction;
        }

        return null;
    }

    public function findByCompte(int $compteId): array
    {
        $sql = "SELECT * FROM transactions WHERE compte_id = :compte_id ORDER BY date_operation DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':compte_id' => $compteId]);
        
        $transactions = [];
        
        while ($data = $stmt->fetch()) {
            $transactions[] = new Transaction(
                $data['type_operation'],
                (float)$data['montant'],
                $data['compte_id'],
                $data['description'],
                $data['id'],
                $data['date_operation']
            );
        }
        
        return $transactions;
    }

    public function getSoldeCompte(int $compteId): float
    {
        $sql = "SELECT solde FROM comptes WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $compteId]);
        
        return (float)$stmt->fetchColumn();
    }
}
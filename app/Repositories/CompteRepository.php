<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Compte;
use App\Models\CompteCourant;
use App\Models\CompteEpargne;
use PDO;

class CompteRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create(Compte $compte): ?Compte
    {
        if ($compte instanceof CompteCourant) {
            $sql = "INSERT INTO comptes (numero_compte, solde, type_compte, client_id, limite_decouvert, date_ouverture) 
                    VALUES (:numero, :solde, :type, :client_id, :limite, :date)";
        } else {
            $sql = "INSERT INTO comptes (numero_compte, solde, type_compte, client_id, taux_interet, date_ouverture) 
                    VALUES (:numero, :solde, :type, :client_id, :taux, :date)";
        }
        
        $stmt = $this->db->prepare($sql);
        
        $params = [
            ':numero' => $compte->getNumeroCompte(),
            ':solde' => $compte->getSolde(),
            ':type' => $compte->getTypeCompte(),
            ':client_id' => $compte->getClientId(),
            ':date' => $compte->getDateOuverture()
        ];

        if ($compte instanceof CompteCourant) {
            $params[':limite'] = $compte->getLimiteDecouvert();
        } else {
            $params[':taux'] = $compte->getTauxInteret();
        }

        $success = $stmt->execute($params);

        if ($success) {
            $compteId = $this->db->lastInsertId();
            return $this->find($compteId);
        }

        return null;
    }

    public function find(int $id): ?Compte
    {
        $sql = "SELECT * FROM comptes WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        $data = $stmt->fetch();
        
        if (!$data) {
            return null;
        }

        return $this->hydrateCompte($data);
    }

    public function findAll(): array
    {
        $sql = "SELECT * FROM comptes ORDER BY date_ouverture DESC";
        $stmt = $this->db->query($sql);
        
        $comptes = [];
        
        while ($data = $stmt->fetch()) {
            $comptes[] = $this->hydrateCompte($data);
        }
        
        return $comptes;
    }

    public function findByClient(int $clientId): array
    {
        $sql = "SELECT * FROM comptes WHERE client_id = :client_id ORDER BY type_compte";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':client_id' => $clientId]);
        
        $comptes = [];
        
        while ($data = $stmt->fetch()) {
            $comptes[] = $this->hydrateCompte($data);
        }
        
        return $comptes;
    }

    public function updateSolde(int $compteId, float $nouveauSolde): bool
    {
        $sql = "UPDATE comptes SET solde = :solde WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':solde' => $nouveauSolde,
            ':id' => $compteId
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM comptes WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function findByNumero(string $numeroCompte): ?Compte
    {
        $sql = "SELECT * FROM comptes WHERE numero_compte = :numero";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':numero' => $numeroCompte]);
        
        $data = $stmt->fetch();
        
        if (!$data) {
            return null;
        }

        return $this->hydrateCompte($data);
    }

    public function isSoldeZero(int $compteId): bool
    {
        $sql = "SELECT solde FROM comptes WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $compteId]);
        
        return $stmt->fetchColumn() == 0;
    }

    private function hydrateCompte(array $data): Compte
    {
        if ($data['type_compte'] === 'courant') {
            return new CompteCourant(
                $data['numero_compte'],
                (float)$data['solde'],
                $data['client_id'],
                (float)$data['limite_decouvert'],
                $data['id'],
                $data['date_ouverture']
            );
        } else {
            return new CompteEpargne(
                $data['numero_compte'],
                (float)$data['solde'],
                $data['client_id'],
                (float)$data['taux_interet'],
                $data['id'],
                $data['date_ouverture']
            );
        }
    }
}
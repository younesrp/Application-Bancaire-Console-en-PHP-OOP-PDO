<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Client;
use PDO;

class ClientRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create(Client $client): ?Client
    {
        $sql = "INSERT INTO clients (nom, prenom, email, telephone, adresse, date_creation) 
                VALUES (:nom, :prenom, :email, :telephone, :adresse, :date_creation)";
        
        $stmt = $this->db->prepare($sql);
        
        $success = $stmt->execute([
            ':nom' => $client->getNom(),
            ':prenom' => $client->getPrenom(),
            ':email' => $client->getEmail(),
            ':telephone' => $client->getTelephone(),
            ':adresse' => $client->getAdresse(),
            ':date_creation' => $client->getDateCreation()
        ]);

        if ($success) {
            $client = new Client(
                $client->getNom(),
                $client->getPrenom(),
                $client->getEmail(),
                $client->getTelephone(),
                $client->getAdresse(),
                $this->db->lastInsertId(),
                $client->getDateCreation()
            );
            return $client;
        }

        return null;
    }

    public function find(int $id): ?Client
    {
        $sql = "SELECT * FROM clients WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        $data = $stmt->fetch();
        
        if (!$data) {
            return null;
        }

        return new Client(
            $data['nom'],
            $data['prenom'],
            $data['email'],
            $data['telephone'],
            $data['adresse'],
            $data['id'],
            $data['date_creation']
        );
    }

    public function findAll(): array
    {
        $sql = "SELECT * FROM clients ORDER BY nom, prenom";
        $stmt = $this->db->query($sql);
        
        $clients = [];
        
        while ($data = $stmt->fetch()) {
            $clients[] = new Client(
                $data['nom'],
                $data['prenom'],
                $data['email'],
                $data['telephone'],
                $data['adresse'],
                $data['id'],
                $data['date_creation']
            );
        }
        
        return $clients;
    }

    public function update(Client $client): bool
    {
        $sql = "UPDATE clients SET nom = :nom, prenom = :prenom, email = :email, 
                telephone = :telephone, adresse = :adresse WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([
            ':nom' => $client->getNom(),
            ':prenom' => $client->getPrenom(),
            ':email' => $client->getEmail(),
            ':telephone' => $client->getTelephone(),
            ':adresse' => $client->getAdresse(),
            ':id' => $client->getId()
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM clients WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function findByEmail(string $email): ?Client
    {
        $sql = "SELECT * FROM clients WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        
        $data = $stmt->fetch();
        
        if (!$data) {
            return null;
        }

        return new Client(
            $data['nom'],
            $data['prenom'],
            $data['email'],
            $data['telephone'],
            $data['adresse'],
            $data['id'],
            $data['date_creation']
        );
    }

    public function hasAccounts(int $clientId): bool
    {
        $sql = "SELECT COUNT(*) FROM comptes WHERE client_id = :client_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':client_id' => $clientId]);
        
        return $stmt->fetchColumn() > 0;
    }
}
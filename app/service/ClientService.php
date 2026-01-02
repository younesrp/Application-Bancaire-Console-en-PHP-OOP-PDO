<?php
namespace App\Services;

use App\Models\Client;
use App\Repositories\ClientRepository;
use App\Repositories\CompteRepository;

class ClientService
{
    private ClientRepository $clientRepository;
    private CompteRepository $compteRepository;

    public function __construct()
    {
        $this->clientRepository = new ClientRepository();
        $this->compteRepository = new CompteRepository();
    }

    public function creerClient(
        string $nom,
        string $prenom,
        string $email,
        string $telephone = '',
        string $adresse = ''
    ): Client {
        // Vérifier l'unicité de l'email
        $clientExistant = $this->clientRepository->findByEmail($email);
        
        if ($clientExistant) {
            throw new \Exception("Un client avec cet email existe déjà");
        }

        $client = new Client($nom, $prenom, $email, $telephone, $adresse);
        $clientCree = $this->clientRepository->create($client);
        
        if (!$clientCree) {
            throw new \Exception("Erreur lors de la création du client");
        }
        
        return $clientCree;
    }

    public function listerClients(): array
    {
        return $this->clientRepository->findAll();
    }

    public function obtenirClient(int $id): ?Client
    {
        return $this->clientRepository->find($id);
    }

    public function modifierClient(
        int $id,
        string $nom,
        string $prenom,
        string $email,
        string $telephone = '',
        string $adresse = ''
    ): bool {
        $client = $this->clientRepository->find($id);
        
        if (!$client) {
            throw new \Exception("Client non trouvé");
        }

        // Vérifier l'unicité de l'email
        $clientAvecEmail = $this->clientRepository->findByEmail($email);
        
        if ($clientAvecEmail && $clientAvecEmail->getId() !== $id) {
            throw new \Exception("Cet email est déjà utilisé par un autre client");
        }

        $client->setNom($nom);
        $client->setPrenom($prenom);
        $client->setEmail($email);
        $client->setTelephone($telephone);
        $client->setAdresse($adresse);

        return $this->clientRepository->update($client);
    }

    public function supprimerClient(int $id): bool
    {
        // Vérifier si le client a des comptes
        if ($this->clientRepository->hasAccounts($id)) {
            throw new \Exception("Impossible de supprimer un client ayant des comptes bancaires");
        }

        return $this->clientRepository->delete($id);
    }

    public function obtenirComptesClient(int $clientId): array
    {
        return $this->compteRepository->findByClient($clientId);
    }
}
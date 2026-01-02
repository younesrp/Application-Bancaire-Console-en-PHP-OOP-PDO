<?php
namespace App\Models;

abstract class Compte
{
    protected ?int $id;
    protected string $numeroCompte;
    protected float $solde;
    protected string $typeCompte;
    protected string $dateOuverture;
    protected int $clientId;

    public function __construct(
        string $numeroCompte,
        float $solde,
        string $typeCompte,
        int $clientId,
        ?int $id = null,
        ?string $dateOuverture = null
    ) {
        $this->numeroCompte = $numeroCompte;
        $this->solde = $solde;
        $this->typeCompte = $typeCompte;
        $this->clientId = $clientId;
        $this->id = $id;
        $this->dateOuverture = $dateOuverture ?? date('Y-m-d H:i:s');
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getNumeroCompte(): string { return $this->numeroCompte; }
    public function getSolde(): float { return $this->solde; }
    public function getTypeCompte(): string { return $this->typeCompte; }
    public function getDateOuverture(): string { return $this->dateOuverture; }
    public function getClientId(): int { return $this->clientId; }

    // Méthodes abstraites
    abstract public function deposer(float $montant): float;
    abstract public function retirer(float $montant): float;

    // Méthodes concrètes
    public function crediter(float $montant): void
    {
        if ($montant <= 0) {
            throw new \InvalidArgumentException("Le montant doit être positif");
        }
        $this->solde += $montant;
    }

    public function debiter(float $montant): void
    {
        if ($montant <= 0) {
            throw new \InvalidArgumentException("Le montant doit être positif");
        }
        $this->solde -= $montant;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'numero_compte' => $this->numeroCompte,
            'solde' => $this->solde,
            'type_compte' => $this->typeCompte,
            'date_ouverture' => $this->dateOuverture,
            'client_id' => $this->clientId
        ];
    }
}
<?php
namespace App\Models;

class Transaction
{
    private ?int $id;
    private string $typeOperation;
    private float $montant;
    private string $dateOperation;
    private int $compteId;
    private string $description;

    public function __construct(
        string $typeOperation,
        float $montant,
        int $compteId,
        string $description = '',
        ?int $id = null,
        ?string $dateOperation = null
    ) {
        $this->setTypeOperation($typeOperation);
        $this->setMontant($montant);
        $this->compteId = $compteId;
        $this->description = $description;
        $this->id = $id;
        $this->dateOperation = $dateOperation ?? date('Y-m-d H:i:s');
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getTypeOperation(): string { return $this->typeOperation; }
    public function getMontant(): float { return $this->montant; }
    public function getDateOperation(): string { return $this->dateOperation; }
    public function getCompteId(): int { return $this->compteId; }
    public function getDescription(): string { return $this->description; }

    // Setters avec validation
    public function setTypeOperation(string $typeOperation): void
    {
        $typesValides = ['depot', 'retrait', 'frais'];
        
        if (!in_array($typeOperation, $typesValides)) {
            throw new \InvalidArgumentException("Type d'opération invalide");
        }
        
        $this->typeOperation = $typeOperation;
    }

    public function setMontant(float $montant): void
    {
        if ($montant <= 0) {
            throw new \InvalidArgumentException("Le montant doit être positif");
        }
        
        $this->montant = $montant;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'type_operation' => $this->typeOperation,
            'montant' => $this->montant,
            'date_operation' => $this->dateOperation,
            'compte_id' => $this->compteId,
            'description' => $this->description
        ];
    }

    public function afficherDetails(): string
    {
        $type = $this->typeOperation === 'depot' ? 'Dépôt' : 
                ($this->typeOperation === 'retrait' ? 'Retrait' : 'Frais');
        
        $signe = $this->typeOperation === 'depot' ? '+' : '-';
        
        return sprintf(
            "[%s] %s %s%s - %s",
            $this->dateOperation,
            $type,
            $signe,
            $this->montant,
            $this->description
        );
    }
}
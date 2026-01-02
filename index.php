<?php
// Autoloading simple
spl_autoload_register(function ($className) {
    $file = __DIR__ . '/' . str_replace('\\', '/', $className) . '.php';
    
    if (file_exists($file)) {
        require_once $file;
    }
});

// Inclusion des classes principales
require_once 'app/Core/Database.php';
require_once 'app/Core/Console.php';

use App\Core\Console;
use App\Services\ClientService;
use App\Services\CompteService;
use App\Services\TransactionService;

class ApplicationBancaire
{
    private ClientService $clientService;
    private CompteService $compteService;
    private TransactionService $transactionService;

    public function __construct()
    {
        $this->clientService = new ClientService();
        $this->compteService = new CompteService();
        $this->transactionService = new TransactionService();
    }

    public function run(): void
    {
        while (true) {
            $this->afficherMenuPrincipal();
            $choix = Console::readInput("Votre choix");
            
            switch ($choix) {
                case '1':
                    $this->gererClients();
                    break;
                case '2':
                    $this->gererComptes();
                    break;
                case '3':
                    $this->gererTransactions();
                    break;
                case '0':
                    Console::printLine("Merci d'avoir utilisé l'application bancaire. Au revoir!", 'green');
                    exit(0);
                default:
                    Console::printLine("Choix invalide. Veuillez réessayer.", 'red');
                    Console::readInput("Appuyez sur Entrée pour continuer...");
            }
        }
    }

    private function afficherMenuPrincipal(): void
    {
        $options = [
            '1' => 'Gestion des clients',
            '2' => 'Gestion des comptes',
            '3' => 'Gestion des transactions',
            '0' => 'Quitter l\'application'
        ];
        
        Console::displayMenu('Application Bancaire', $options);
    }

    private function gererClients(): void
    {
        while (true) {
            $options = [
                '1' => 'Créer un nouveau client',
                '2' => 'Lister tous les clients',
                '3' => 'Consulter un client',
                '4' => 'Modifier un client',
                '5' => 'Supprimer un client',
                '6' => 'Consulter les comptes d\'un client',
                '0' => 'Retour au menu principal'
            ];
            
            Console::displayMenu('Gestion des Clients', $options);
            $choix = Console::readInput("Votre choix");
            
            switch ($choix) {
                case '1':
                    $this->creerClient();
                    break;
                case '2':
                    $this->listerClients();
                    break;
                case '3':
                    $this->consulterClient();
                    break;
                case '4':
                    $this->modifierClient();
                    break;
                case '5':
                    $this->supprimerClient();
                    break;
                case '6':
                    $this->consulterComptesClient();
                    break;
                case '0':
                    return;
                default:
                    Console::printLine("Choix invalide.", 'red');
            }
            
            Console::readInput("Appuyez sur Entrée pour continuer...");
        }
    }

    private function creerClient(): void
    {
        Console::printLine("=== CRÉATION D'UN CLIENT ===", 'cyan');
        
        try {
            $nom = Console::readInput("Nom : ");
            $prenom = Console::readInput("Prénom : ");
            $email = Console::readInput("Email : ");
            $telephone = Console::readInput("Téléphone (optionnel) : ");
            $adresse = Console::readInput("Adresse (optionnel) : ");
            
            $client = $this->clientService->creerClient($nom, $prenom, $email, $telephone, $adresse);
            
            Console::printLine("Client créé avec succès !", 'green');
            Console::printLine("ID : " . $client->getId(), 'yellow');
            Console::printLine("Nom complet : " . $client->getFullName(), 'yellow');
            
        } catch (Exception $e) {
            Console::printLine("Erreur : " . $e->getMessage(), 'red');
        }
    }

    private function listerClients(): void
    {
        Console::printLine("=== LISTE DES CLIENTS ===", 'cyan');
        
        $clients = $this->clientService->listerClients();
        
        if (empty($clients)) {
            Console::printLine("Aucun client trouvé.", 'yellow');
            return;
        }
        
        Console::printLine(str_pad("ID", 5) . str_pad("Nom", 20) . str_pad("Prénom", 20) . "Email", 'green');
        Console::printLine(str_repeat("-", 70), 'green');
        
        foreach ($clients as $client) {
            echo str_pad($client->getId(), 5);
            echo str_pad($client->getNom(), 20);
            echo str_pad($client->getPrenom(), 20);
            echo $client->getEmail() . PHP_EOL;
        }
    }

    private function consulterClient(): void
    {
        $id = (int)Console::readInput("ID du client : ");
        
        $client = $this->clientService->obtenirClient($id);
        
        if (!$client) {
            Console::printLine("Client non trouvé.", 'red');
            return;
        }
        
        Console::printLine("=== INFORMATIONS CLIENT ===", 'cyan');
        Console::printLine("ID : " . $client->getId(), 'yellow');
        Console::printLine("Nom : " . $client->getNom(), 'yellow');
        Console::printLine("Prénom : " . $client->getPrenom(), 'yellow');
        Console::printLine("Email : " . $client->getEmail(), 'yellow');
        Console::printLine("Téléphone : " . $client->getTelephone(), 'yellow');
        Console::printLine("Adresse : " . $client->getAdresse(), 'yellow');
        Console::printLine("Date d'inscription : " . $client->getDateCreation(), 'yellow');
    }

    private function modifierClient(): void
    {
        $id = (int)Console::readInput("ID du client à modifier : ");
        
        $client = $this->clientService->obtenirClient($id);
        
        if (!$client) {
            Console::printLine("Client non trouvé.", 'red');
            return;
        }
        
        Console::printLine("=== MODIFICATION CLIENT ===", 'cyan');
        Console::printLine("Laissez vide pour conserver la valeur actuelle.", 'yellow');
        
        $nom = Console::readInput("Nouveau nom [" . $client->getNom() . "] : ");
        $prenom = Console::readInput("Nouveau prénom [" . $client->getPrenom() . "] : ");
        $email = Console::readInput("Nouvel email [" . $client->getEmail() . "] : ");
        $telephone = Console::readInput("Nouveau téléphone [" . $client->getTelephone() . "] : ");
        $adresse = Console::readInput("Nouvelle adresse [" . $client->getAdresse() . "] : ");
        
        $nom = empty($nom) ? $client->getNom() : $nom;
        $prenom = empty($prenom) ? $client->getPrenom() : $prenom;
        $email = empty($email) ? $client->getEmail() : $email;
        $telephone = empty($telephone) ? $client->getTelephone() : $telephone;
        $adresse = empty($adresse) ? $client->getAdresse() : $adresse;
        
        try {
            $success = $this->clientService->modifierClient($id, $nom, $prenom, $email, $telephone, $adresse);
            
            if ($success) {
                Console::printLine("Client modifié avec succès !", 'green');
            } else {
                Console::printLine("Erreur lors de la modification.", 'red');
            }
            
        } catch (Exception $e) {
            Console::printLine("Erreur : " . $e->getMessage(), 'red');
        }
    }

    private function supprimerClient(): void
    {
        $id = (int)Console::readInput("ID du client à supprimer : ");
        
        try {
            $success = $this->clientService->supprimerClient($id);
            
            if ($success) {
                Console::printLine("Client supprimé avec succès !", 'green');
            } else {
                Console::printLine("Erreur lors de la suppression.", 'red');
            }
            
        } catch (Exception $e) {
            Console::printLine("Erreur : " . $e->getMessage(), 'red');
        }
    }

    private function consulterComptesClient(): void
    {
        $id = (int)Console::readInput("ID du client : ");
        
        $comptes = $this->clientService->obtenirComptesClient($id);
        
        if (empty($comptes)) {
            Console::printLine("Ce client n'a pas de comptes bancaires.", 'yellow');
            return;
        }
        
        Console::printLine("=== COMPTES DU CLIENT ===", 'cyan');
        
        foreach ($comptes as $compte) {
            Console::printLine("Numéro : " . $compte->getNumeroCompte(), 'yellow');
            Console::printLine("Type : " . $compte->getTypeCompte(), 'yellow');
            Console::printLine("Solde : " . $compte->getSolde() . " $", 'yellow');
            Console::printLine("Date ouverture : " . $compte->getDateOuverture(), 'yellow');
            
            if ($compte instanceof \App\Models\CompteCourant) {
                Console::printLine("Limite découvert : " . $compte->getLimiteDecouvert() . " $", 'yellow');
            } elseif ($compte instanceof \App\Models\CompteEpargne) {
                Console::printLine("Taux d'intérêt : " . $compte->getTauxInteret() . " %", 'yellow');
            }
            
            Console::printLine("---", 'cyan');
        }
    }

    private function gererComptes(): void
    {
        while (true) {
            $options = [
                '1' => 'Créer un nouveau compte',
                '2' => 'Lister tous les comptes',
                '3' => 'Consulter un compte',
                '4' => 'Supprimer un compte',
                '0' => 'Retour au menu principal'
            ];
            
            Console::displayMenu('Gestion des Comptes', $options);
            $choix = Console::readInput("Votre choix");
            
            switch ($choix) {
                case '1':
                    $this->creerCompte();
                    break;
                case '2':
                    $this->listerComptes();
                    break;
                case '3':
                    $this->consulterCompte();
                    break;
                case '4':
                    $this->supprimerCompte();
                    break;
                case '0':
                    return;
                default:
                    Console::printLine("Choix invalide.", 'red');
            }
            
            Console::readInput("Appuyez sur Entrée pour continuer...");
        }
    }

    private function creerCompte(): void
    {
        Console::printLine("=== CRÉATION D'UN COMPTE ===", 'cyan');
        
        try {
            // Demander le client
            $clientId = (int)Console::readInput("ID du client : ");
            
            // Vérifier si le client existe
            $client = $this->clientService->obtenirClient($clientId);
            
            if (!$client) {
                throw new Exception("Client non trouvé");
            }
            
            // Choisir le type de compte
            Console::printLine("Types de compte disponibles :", 'yellow');
            Console::printLine("1. Compte Courant", 'yellow');
            Console::printLine("2. Compte Épargne", 'yellow');
            
            $typeChoix = Console::readInput("Votre choix (1-2) : ");
            
            if ($typeChoix === '1') {
                $type = 'courant';
                $param = (float)Console::readInput("Limite de découvert (défaut 500) : ");
                $param = $param > 0 ? $param : 500.0;
            } elseif ($typeChoix === '2') {
                $type = 'epargne';
                $param = (float)Console::readInput("Taux d'intérêt (défaut 1.5%) : ");
                $param = $param > 0 ? $param : 1.5;
            } else {
                throw new Exception("Type de compte invalide");
            }
            
            $soldeInitial = (float)Console::readInput("Solde initial (défaut 0) : ");
            $soldeInitial = $soldeInitial > 0 ? $soldeInitial : 0.0;
            
            $compte = $this->compteService->creerCompte($type, $clientId, $soldeInitial, $param);
            
            Console::printLine("Compte créé avec succès !", 'green');
            Console::printLine("Numéro de compte : " . $compte->getNumeroCompte(), 'yellow');
            Console::printLine("Type : " . $compte->getTypeCompte(), 'yellow');
            Console::printLine("Solde initial : " . $compte->getSolde() . " $", 'yellow');
            
        } catch (Exception $e) {
            Console::printLine("Erreur : " . $e->getMessage(), 'red');
        }
    }

    private function listerComptes(): void
    {
        Console::printLine("=== LISTE DES COMPTES ===", 'cyan');
        
        $comptes = $this->compteService->listerComptes();
        
        if (empty($comptes)) {
            Console::printLine("Aucun compte trouvé.", 'yellow');
            return;
        }
        
        Console::printLine(str_pad("Numéro", 15) . str_pad("Type", 12) . str_pad("Solde", 15) . "Client ID", 'green');
        Console::printLine(str_repeat("-", 50), 'green');
        
        foreach ($comptes as $compte) {
            echo str_pad($compte->getNumeroCompte(), 15);
            echo str_pad($compte->getTypeCompte(), 12);
            echo str_pad($compte->getSolde() . " $", 15);
            echo $compte->getClientId() . PHP_EOL;
        }
    }

    private function consulterCompte(): void
    {
        $numero = Console::readInput("Numéro du compte : ");
        
        $compte = $this->compteService->obtenirCompteParNumero($numero);
        
        if (!$compte) {
            Console::printLine("Compte non trouvé.", 'red');
            return;
        }
        
        Console::printLine("=== INFORMATIONS COMPTE ===", 'cyan');
        Console::printLine("Numéro : " . $compte->getNumeroCompte(), 'yellow');
        Console::printLine("Type : " . $compte->getTypeCompte(), 'yellow');
        Console::printLine("Solde : " . $compte->getSolde() . " $", 'yellow');
        Console::printLine("Date ouverture : " . $compte->getDateOuverture(), 'yellow');
        Console::printLine("Client ID : " . $compte->getClientId(), 'yellow');
        
        if ($compte instanceof \App\Models\CompteCourant) {
            Console::printLine("Limite découvert : " . $compte->getLimiteDecouvert() . " $", 'yellow');
        } elseif ($compte instanceof \App\Models\CompteEpargne) {
            Console::printLine("Taux d'intérêt : " . $compte->getTauxInteret() . " %", 'yellow');
        }
    }

    private function supprimerCompte(): void
    {
        $numero = Console::readInput("Numéro du compte à supprimer : ");
        
        try {
            $compte = $this->compteService->obtenirCompteParNumero($numero);
            
            if (!$compte) {
                throw new Exception("Compte non trouvé");
            }
            
            $success = $this->compteService->supprimerCompte($compte->getId());
            
            if ($success) {
                Console::printLine("Compte supprimé avec succès !", 'green');
            } else {
                Console::printLine("Erreur lors de la suppression.", 'red');
            }
            
        } catch (Exception $e) {
            Console::printLine("Erreur : " . $e->getMessage(), 'red');
        }
    }

    private function gererTransactions(): void
    {
        while (true) {
            $options = [
                '1' => 'Effectuer un dépôt',
                '2' => 'Effectuer un retrait',
                '3' => 'Consulter l\'historique des transactions',
                '0' => 'Retour au menu principal'
            ];
            
            Console::displayMenu('Gestion des Transactions', $options);
            $choix = Console::readInput("Votre choix");
            
            switch ($choix) {
                case '1':
                    $this->effectuerDepot();
                    break;
                case '2':
                    $this->effectuerRetrait();
                    break;
                case '3':
                    $this->consulterHistorique();
                    break;
                case '0':
                    return;
                default:
                    Console::printLine("Choix invalide.", 'red');
            }
            
            Console::readInput("Appuyez sur Entrée pour continuer...");
        }
    }

    private function effectuerDepot(): void
    {
        Console::printLine("=== EFFECTUER UN DÉPÔT ===", 'cyan');
        
        try {
            $compteId = (int)Console::readInput("ID du compte : ");
            $montant = (float)Console::readInput("Montant à déposer : ");
            $description = Console::readInput("Description (optionnel) : ");
            
            if ($montant <= 0) {
                throw new Exception("Le montant doit être positif");
            }
            
            $resultat = $this->transactionService->effectuerDepot($compteId, $montant, $description);
            
            if ($resultat['success']) {
                Console::printLine("Dépôt effectué avec succès !", 'green');
                Console::printLine("Montant déposé : " . $resultat['montant_depose'] . " $", 'yellow');
                
                if ($resultat['frais'] > 0) {
                    Console::printLine("Frais appliqués : " . $resultat['frais'] . " $", 'yellow');
                    Console::printLine("Montant net crédité : " . $resultat['montant_net'] . " $", 'yellow');
                }
                
                Console::printLine("Nouveau solde : " . $resultat['nouveau_solde'] . " $", 'green');
            }
            
        } catch (Exception $e) {
            Console::printLine("Erreur : " . $e->getMessage(), 'red');
        }
    }

    private function effectuerRetrait(): void
    {
        Console::printLine("=== EFFECTUER UN RETRAIT ===", 'cyan');
        
        try {
            $compteId = (int)Console::readInput("ID du compte : ");
            $montant = (float)Console::readInput("Montant à retirer : ");
            $description = Console::readInput("Description (optionnel) : ");
            
            if ($montant <= 0) {
                throw new Exception("Le montant doit être positif");
            }
            
            $resultat = $this->transactionService->effectuerRetrait($compteId, $montant, $description);
            
            if ($resultat['success']) {
                Console::printLine("Retrait effectué avec succès !", 'green');
                Console::printLine("Montant retiré : " . $resultat['montant_retire'] . " $", 'yellow');
                Console::printLine("Nouveau solde : " . $resultat['nouveau_solde'] . " $", 'green');
            }
            
        } catch (Exception $e) {
            Console::printLine("Erreur : " . $e->getMessage(), 'red');
        }
    }

    private function consulterHistorique(): void
    {
        Console::printLine("=== HISTORIQUE DES TRANSACTIONS ===", 'cyan');
        
        $compteId = (int)Console::readInput("ID du compte : ");
        
        try {
            $transactions = $this->transactionService->obtenirHistorique($compteId);
            
            if (empty($transactions)) {
                Console::printLine("Aucune transaction trouvée pour ce compte.", 'yellow');
                return;
            }
            
            $solde = $this->transactionService->obtenirSolde($compteId);
            Console::printLine("Solde actuel : " . $solde . " $", 'green');
            Console::printLine("", 'green');
            
            foreach ($transactions as $transaction) {
                $couleur = $transaction->getTypeOperation() === 'depot' ? 'green' : 'red';
                Console::printLine($transaction->afficherDetails(), $couleur);
            }
            
        } catch (Exception $e) {
            Console::printLine("Erreur : " . $e->getMessage(), 'red');
        }
    }
}

// Point d'entrée de l'application
try {
    Console::printLine("=== APPLICATION BANCAIRE CONSOLE ===", 'cyan');
    Console::printLine("Développée en PHP OOP avec PDO", 'yellow');
    Console::printLine("", 'yellow');
    
    $app = new ApplicationBancaire();
    $app->run();
    
} catch (Exception $e) {
    Console::printLine("Erreur fatale : " . $e->getMessage(), 'red');
    Console::printLine($e->getTraceAsString(), 'red');
    exit(1);
}
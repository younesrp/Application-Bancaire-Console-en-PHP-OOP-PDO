
CREATE DATABASE IF NOT EXISTS banque_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE banque_db;

CREATE TABLE clients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    telephone VARCHAR(20),
    adresse TEXT,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE comptes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    numero_compte VARCHAR(20) UNIQUE NOT NULL,
    solde DECIMAL(15, 2) DEFAULT 0.00,
    type_compte ENUM('courant', 'epargne') NOT NULL,
    date_ouverture DATETIME DEFAULT CURRENT_TIMESTAMP,
    client_id INT NOT NULL,
    limite_decouvert DECIMAL(15, 2) DEFAULT 500.00,
    taux_interet DECIMAL(5, 2) DEFAULT 1.5,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
);

CREATE TABLE transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    type_operation ENUM('depot', 'retrait', 'frais') NOT NULL,
    montant DECIMAL(15, 2) NOT NULL,
    date_operation DATETIME DEFAULT CURRENT_TIMESTAMP,
    compte_id INT NOT NULL,
    description TEXT,
    FOREIGN KEY (compte_id) REFERENCES comptes(id) ON DELETE CASCADE
);

CREATE INDEX idx_compte_client ON comptes(client_id);
CREATE INDEX idx_transaction_compte ON transactions(compte_id);
CREATE INDEX idx_transaction_date ON transactions(date_operation);
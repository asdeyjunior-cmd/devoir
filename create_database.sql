-- ============================================================
--  DEAR SHOP — Script de création de la base de données
--  Exécutez ce fichier dans phpMyAdmin ou via la commande :
--  mysql -u root -p < create_database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS dear_shop
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE dear_shop;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nom           VARCHAR(100)  NOT NULL,
    prenom        VARCHAR(100)  NOT NULL,
    contact       VARCHAR(20)   NOT NULL,
    sexe          ENUM('masculin','feminin') NOT NULL,
    date_naissance DATE         NOT NULL,
    ville         VARCHAR(100)  NOT NULL,
    quartier      VARCHAR(100)  NOT NULL,
    pays          VARCHAR(10)   NOT NULL,
    email         VARCHAR(150)  NOT NULL UNIQUE,
    mot_de_passe  VARCHAR(255)  NOT NULL,   -- stocké hashé avec password_hash()
    date_inscription DATETIME   NOT NULL DEFAULT CURRENT_TIMESTAMP,
    derniere_connexion DATETIME,
    actif         TINYINT(1)    NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des commandes
CREATE TABLE IF NOT EXISTS commandes (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    produit_nom   VARCHAR(200)  NOT NULL,
    quantite      INT           NOT NULL DEFAULT 1,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    statut        ENUM('en_attente','confirmee','expediee','livree','annulee') NOT NULL DEFAULT 'en_attente',
    date_commande DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index pour les recherches fréquentes
CREATE INDEX idx_email   ON utilisateurs(email);
CREATE INDEX idx_user_id ON commandes(utilisateur_id);

-- Message de confirmation
SELECT 'Base de données dear_shop créée avec succès !' AS message;

CREATE DATABASE arcadia;
USE arcadia;

CREATE TABLE client (
    id_client        INT AUTO_INCREMENT PRIMARY KEY,
    pseudo           VARCHAR(50)  NOT NULL UNIQUE,
    email            VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe     VARCHAR(255) NOT NULL,
    date_inscription DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categorie (
    id_categorie          INT AUTO_INCREMENT PRIMARY KEY,
    nom_categorie         VARCHAR(50) NOT NULL UNIQUE,
    description_categorie TEXT
);

CREATE TABLE pack (
    id_pack             INT AUTO_INCREMENT PRIMARY KEY,
    id_categorie        INT NOT NULL,
    nom_pack            VARCHAR(50)  NOT NULL UNIQUE,
    cpu_vcores          TINYINT  UNSIGNED NOT NULL,
    ram_go              SMALLINT UNSIGNED NOT NULL,
    stockage_go         SMALLINT UNSIGNED NOT NULL,
    type_support        ENUM('Standard','Prioritaire') NOT NULL,
    joueurs_recommandes SMALLINT UNSIGNED NOT NULL,
    prix_mensuel        DECIMAL(6,2) NOT NULL,
    CONSTRAINT fk_pack_categorie
        FOREIGN KEY (id_categorie) REFERENCES categorie(id_categorie)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE commande (
    id_commande     INT AUTO_INCREMENT PRIMARY KEY,
    id_client       INT NOT NULL,
    date_commande   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut_commande ENUM('panier','validee','payee','annulee') NOT NULL DEFAULT 'panier',
    montant_total   DECIMAL(8,2) NOT NULL DEFAULT 0,
    CONSTRAINT fk_commande_client
        FOREIGN KEY (id_client) REFERENCES client(id_client)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE ligne_commande (
    id_ligne      INT AUTO_INCREMENT PRIMARY KEY,
    id_commande   INT NOT NULL,
    id_pack       INT NOT NULL,
    quantite      TINYINT UNSIGNED NOT NULL DEFAULT 1,
    prix_unitaire DECIMAL(6,2) NOT NULL,
    CONSTRAINT fk_ligne_commande
        FOREIGN KEY (id_commande) REFERENCES commande(id_commande)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_ligne_pack
        FOREIGN KEY (id_pack) REFERENCES pack(id_pack)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE paiement (
    id_paiement      INT AUTO_INCREMENT PRIMARY KEY,
    id_commande      INT NOT NULL UNIQUE,
    montant_paye     DECIMAL(8,2) NOT NULL,
    date_paiement    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut_paiement  ENUM('en_attente','reussi','echoue','rembourse') NOT NULL,
    reference_stripe VARCHAR(100) UNIQUE,
    methode_paiement VARCHAR(30) NOT NULL,
    CONSTRAINT fk_paiement_commande
        FOREIGN KEY (id_commande) REFERENCES commande(id_commande)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE facture (
    id_facture     INT AUTO_INCREMENT PRIMARY KEY,
    id_paiement    INT NOT NULL UNIQUE,
    numero_facture VARCHAR(20) NOT NULL UNIQUE,
    date_emission  DATE NOT NULL,
    montant_ttc    DECIMAL(8,2) NOT NULL,
    CONSTRAINT fk_facture_paiement
        FOREIGN KEY (id_paiement) REFERENCES paiement(id_paiement)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE serveur (
    id_serveur      INT AUTO_INCREMENT PRIMARY KEY,
    id_client       INT NOT NULL,
    id_pack         INT NOT NULL,
    id_commande     INT NOT NULL,
    nom_serveur     VARCHAR(50) NOT NULL,
    adresse_ip      VARCHAR(100),
    statut_serveur  ENUM('actif','suspendu','expire') NOT NULL DEFAULT 'actif',
    date_creation   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_expiration DATETIME NOT NULL,
    CONSTRAINT fk_serveur_client
        FOREIGN KEY (id_client) REFERENCES client(id_client)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_serveur_pack
        FOREIGN KEY (id_pack) REFERENCES pack(id_pack)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_serveur_commande
        FOREIGN KEY (id_commande) REFERENCES commande(id_commande)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE ticket (
    id_ticket            INT AUTO_INCREMENT PRIMARY KEY,
    id_client            INT NOT NULL,
    sujet                VARCHAR(150) NOT NULL,
    statut_ticket        ENUM('ouvert','en_cours','resolu','ferme') NOT NULL DEFAULT 'ouvert',
    priorite             ENUM('basse','normale','haute') NOT NULL DEFAULT 'normale',
    date_creation_ticket DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_cloture         DATETIME,
    CONSTRAINT fk_ticket_client
        FOREIGN KEY (id_client) REFERENCES client(id_client)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE message (
    id_message  INT AUTO_INCREMENT PRIMARY KEY,
    id_ticket   INT NOT NULL,
    id_client   INT,
    contenu     TEXT NOT NULL,
    date_envoi  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    auteur_type ENUM('client','support') NOT NULL,
    CONSTRAINT fk_message_ticket
        FOREIGN KEY (id_ticket) REFERENCES ticket(id_ticket)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_message_client
        FOREIGN KEY (id_client) REFERENCES client(id_client)
        ON DELETE SET NULL ON UPDATE CASCADE
);

INSERT INTO categorie (nom_categorie, description_categorie) VALUES
    ('Overworld', 'Packs débutants pour petits serveurs entre amis'),
    ('Nether',    'Packs intermédiaires pour communautés moyennes'),
    ('End',       'Packs hautes performances pour grandes communautés');

INSERT INTO pack
    (id_categorie, nom_pack, cpu_vcores, ram_go, stockage_go,
     type_support, joueurs_recommandes, prix_mensuel)
VALUES
    (1, 'Pack Villageois',    2,  4,  20, 'Standard',     5,    5.00),
    (1, 'Pack Creeper',       2,  6,  30, 'Standard',    10,   10.00),
    (2, 'Pack Piglin',        4,  8,  40, 'Standard',    20,   25.00),
    (2, 'Pack Ghast',         6, 16,  85, 'Standard',    50,   35.00),
    (3, 'Pack Enderman',     10, 32, 150, 'Prioritaire', 100,  50.00),
    (3, 'Pack Ender Dragon', 16, 64, 500, 'Prioritaire', 250, 100.00);

CREATE INDEX idx_commande_client ON commande(id_client);
CREATE INDEX idx_commande_statut ON commande(statut_commande);
CREATE INDEX idx_serveur_client  ON serveur(id_client);
CREATE INDEX idx_serveur_statut  ON serveur(statut_serveur);
CREATE INDEX idx_ticket_client   ON ticket(id_client);
CREATE INDEX idx_ticket_statut   ON ticket(statut_ticket);
CREATE INDEX idx_message_ticket  ON message(id_ticket);

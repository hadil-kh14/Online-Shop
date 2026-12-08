
USE boutique;

-- =====================================
-- 1. TABLE ADMIN
-- =====================================
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- =====================================
-- 2. TABLE CATEGORIE
-- =====================================
CREATE TABLE categorie (
    code INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- =====================================
-- 3. TABLE PRODUIT
-- =====================================
CREATE TABLE produit (
    reference INT AUTO_INCREMENT PRIMARY KEY,
    designation VARCHAR(100) NOT NULL,
    quantite_stock INT NOT NULL DEFAULT 0,
    prix DECIMAL(10,2) NOT NULL,
    photo VARCHAR(255),
    disponible BOOLEAN DEFAULT TRUE,
    en_promo BOOLEAN DEFAULT FALSE,
    prix_promo DECIMAL(10,2),
    code_categorie INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_produit_categorie
    FOREIGN KEY (code_categorie)
    REFERENCES categorie(code)
    ON UPDATE CASCADE
    ON DELETE SET NULL
) ENGINE=InnoDB;


-- =====================================
-- 4. TABLE CLIENT
-- =====================================
CREATE TABLE client (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    adresse TEXT,
    telephone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- =====================================
-- 5. TABLE COMMANDE CLIENT 
-- =====================================
CREATE TABLE commande (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT NOT NULL,
    date_commande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('en attente', 'validée', 'livrée')
           DEFAULT 'en attente',
    date_livraison DATE,
    total DECIMAL(10,2) NOT NULL DEFAULT 0.00,

    CONSTRAINT fk_commande_client
    FOREIGN KEY (id_client)
    REFERENCES client(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;


-- =====================================
-- 6. TABLE LIGNE_COMMANDE ADMIN
-- =====================================
CREATE TABLE ligne_commande (
    id_commande INT NOT NULL,
    ref_produit INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,

    PRIMARY KEY (id_commande, ref_produit),

    CONSTRAINT fk_ligne_commande
    FOREIGN KEY (id_commande)
    REFERENCES commande(id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,

    CONSTRAINT fk_ligne_produit
    FOREIGN KEY (ref_produit)
    REFERENCES produit(reference)
    ON UPDATE CASCADE
    ON DELETE RESTRICT

) ENGINE=InnoDB;
+
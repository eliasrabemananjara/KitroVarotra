PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    roleType VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS user (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(15) NOT NULL,
    idRole INTEGER,

    CONSTRAINT fk_role
        FOREIGN KEY (idRole) REFERENCES role(id)
);

CREATE TABLE IF NOT EXISTS client (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(100) NOT NULL,
    contact VARCHAR(100) NOT NULL,
    deleted_at TEXT NULL
);

CREATE TABLE IF NOT EXISTS categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    idCategorie INTEGER NOT NULL,
    nom VARCHAR(100) NOT NULL,
    image VARCHAR(255) NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    description TEXT,
    deleted_at TEXT NULL,

    CONSTRAINT fk_categorie
        FOREIGN KEY (idCategorie) REFERENCES categorie(id)
);

CREATE TABLE IF NOT EXISTS statutCommande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code VARCHAR(30) NOT NULL UNIQUE,
    libelle VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    idClient INTEGER NOT NULL,
    dateCommande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    idStatut INTEGER NOT NULL,
    deleted_at TEXT NULL,

    CONSTRAINT fk_client
        FOREIGN KEY (idClient) REFERENCES client(id),

    CONSTRAINT fk_statut_commande
        FOREIGN KEY (idStatut) REFERENCES statutCommande(id)
);

CREATE TABLE IF NOT EXISTS ligneCommande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    idCommande INTEGER NOT NULL,
    idProduit INTEGER NOT NULL,
    quantite INTEGER NOT NULL,
    prixUnitaire DECIMAL(10, 2) NOT NULL,

    CONSTRAINT fk_commande
        FOREIGN KEY (idCommande) REFERENCES commande(id),

    CONSTRAINT fk_produit
        FOREIGN KEY (idProduit) REFERENCES produit(id)
);

CREATE TABLE IF NOT EXISTS historique_action (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    idUser INTEGER,
    action TEXT NOT NULL,
    entite TEXT,
    idEntite INTEGER,
    details TEXT,
    dateAction TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idUser) REFERENCES user(id) ON DELETE SET NULL
);
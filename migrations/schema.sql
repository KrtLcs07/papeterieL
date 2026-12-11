CREATE TABLE utilisateurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'utilisateur',
    email_verifie_le TEXT
);

CREATE TABLE clients (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT,
    email TEXT,
    telephone TEXT,
    adresse TEXT,
    date_suppression TEXT
);

CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE produits (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    description TEXT,
    prix REAL NOT NULL,
    stock INTEGER NOT NULL DEFAULT 0,
    id_categorie INTEGER NOT NULL,
    date_suppression TEXT,
    FOREIGN KEY (id_categorie) REFERENCES categories(id)
);

CREATE TABLE commandes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_client INTEGER,
    id_utilisateur INTEGER NOT NULL,
    date_commande TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut TEXT NOT NULL DEFAULT 'brouillon',
    total REAL NOT NULL DEFAULT 0,
    date_suppression TEXT,
    FOREIGN KEY (id_client) REFERENCES clients(id),
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id)
);

CREATE TABLE lignes_commande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_commande INTEGER NOT NULL,
    id_produit INTEGER NOT NULL,
    quantite INTEGER NOT NULL,
    prix_unitaire REAL NOT NULL,
    FOREIGN KEY (id_commande) REFERENCES commandes(id),
    FOREIGN KEY (id_produit) REFERENCES produits(id)
);

CREATE TABLE reinitialisations_mdp (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL,
    jeton_hash TEXT NOT NULL UNIQUE,
    expire_le TEXT NOT NULL,
    utilise_le TEXT,
    cree_le TEXT NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);


CREATE TABLE verifications_email (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL,
    email TEXT NOT NULL,
    jeton_hash TEXT NOT NULL UNIQUE,
    expire_le TEXT NOT NULL,
    utilise_le TEXT,
    cree_le TEXT NOT NULL,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

CREATE TABLE audit_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER,
    action TEXT NOT NULL,
    details TEXT,
    cree_le TEXT NOT NULL
);

CREATE TABLE historique_statuts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    commande_id INTEGER NOT NULL,
    ancien_statut TEXT NOT NULL,
    nouveau_statut TEXT NOT NULL,
    utilisateur_id INTEGER,
    cree_le TEXT NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id)
);

CREATE TABLE preferences_utilisateur (
    utilisateur_id INTEGER PRIMARY KEY,
    langue TEXT NOT NULL DEFAULT 'fr',
    notifications INTEGER NOT NULL DEFAULT 1,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES
('Rakoto', 'Jean', 'admin@papeterie.test', '$2y$12$mCIWPBDZmd6/UMoBBkAnlOVTeqWd5MsHB2dEPRjT7/gJW6ZHxNx0q', 'administrateur'),
-- mot de passe : Demo1234!
('Andry', 'Paul', 'employe@papeterie.test', '$2y$12$mCIWPBDZmd6/UMoBBkAnlOVTeqWd5MsHB2dEPRjT7/gJW6ZHxNx0q', 'utilisateur'),
-- mot de passe : Demo1234!
('Rasoa', 'Lina', 'gestionnaire@papeterie.test', '$2y$12$mCIWPBDZmd6/UMoBBkAnlOVTeqWd5MsHB2dEPRjT7/gJW6ZHxNx0q', 'gestionnaire'),
-- mot de passe : Demo1234!
('Randria', 'Marc', 'manager@papeterie.test', '$2y$12$mCIWPBDZmd6/UMoBBkAnlOVTeqWd5MsHB2dEPRjT7/gJW6ZHxNx0q', 'manager');
-- mot de passe : Demo1234!


INSERT INTO categories (nom) VALUES ('Cahiers'), ('Stylos');

INSERT INTO produits (nom, prix, stock, id_categorie) VALUES
('Cahier 96 pages', 1500, 100, 1),
('Stylo bleu', 500, 300, 2);

INSERT INTO clients (nom, prenom, email, telephone) VALUES
('Rakoto', 'Hery', 'hery@mail.test', '0340000001'),
('Rabe', 'Soa', 'soa@mail.test', '0340000002');

INSERT INTO commandes (id_client, id_utilisateur, statut, total) VALUES
(1, 2, 'validee', 3500);

INSERT INTO lignes_commande (id_commande, id_produit, quantite, prix_unitaire) VALUES
(1, 1, 2, 1500),
(1, 2, 1, 500);


UPDATE utilisateurs SET email_verifie_le = CURRENT_TIMESTAMP;
INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES
('Rakoto', 'Jean', 'admin@papeterie.test', 'HASH', 'administrateur'),
('Andry', 'Paul', 'employe@papeterie.test', 'HASH', 'utilisateur');

-- commande pour generer le hash dans terminal : php -r "echo password_hash('Admin123!', PASSWORD_DEFAULT);"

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
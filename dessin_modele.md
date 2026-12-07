utilisateurs                 clients
+--------------------+       +--------------------+
| id (PK)            |       | id (PK)            |
| nom                |       | nom                |
| prenom             |       | prenom             |
| email (unique)     |       | email              |
| mot_de_passe       |       | telephone          |
| role               |       | adresse            |
+--------------------+       | date_suppression   |
          | 1                +--------------------+
          |                            | 1
          | N                          | N
          |        commandes           |
          |  +----------------------+  |
          +--| id (PK)              |--+
             | id_client (FK)       |
             | id_utilisateur (FK)  |
             | date_commande        |
             | statut               |
             | total                |
             | date_suppression     |
             +----------------------+
                        | 1
                        | N
             +----------------------+
             | lignes_commande      |
             | id (PK)              |
             | id_commande (FK)     |
             | id_produit (FK)      |
             | quantite             |
             | prix_unitaire        |
             +----------------------+
                        | N
                        | 1
categories           produits
+---------------+    +----------------------+
| id (PK)       | 1  | id (PK)              |
| nom (unique)  |----| nom                  |
+---------------+  N | description          |
                     | prix                 |
                     | stock                |
                     | id_categorie (FK)    |
                     | date_suppression     |
                     +----------------------+
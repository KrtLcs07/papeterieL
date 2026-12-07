# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ                                       | Valeur                                           |
| ------------------------------------------- | ------------------------------------------------ |
| Membre 1 (nom, prénom)                      | RAKOTOMILIARISON Lucas                           |
| ETU 1 (numéro étudiant du membre 1)         | ETU003916                                        |
| Membre 2 (nom, prénom)                      | laeticiaran1029-dev                              |
| ETU 2 (numéro étudiant du membre 2)         | ETU004386                                        |
| Contexte choisi (gargote, papeterie, autre) | papeterie                                        |
| Nom du projet                               | PapeterieL                                       |
| Adresse du dépôt Git                        | https://github.com/laeticiaran1029-dev/PAPETERIE |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| #   | Étape                                                | Statut  | Date de fin |
| --- | ---------------------------------------------------- | ------- | ----------- |
| 1   | Organisation du binôme                               | Terminé | 07-12-2026  |
| 2   | Environnement installé                               | Terminé | 07-12-2026  |
| 3   | Premier « Hello » avec Flight                        | Terminé | 07-12-2026  |
| 4   | Cahier des charges lu et note de recherche commencée | Terminé | 07-12-2026  |
| 5   | Modèle de données et base SQLite                     | À faire | …           |
| 6   | Première entité de bout en bout (clients)            | À faire | …           |
| 7   | Authentification et rôles                            | À faire | …           |
| 8   | Maquettes et retours visuels                         | À faire | …           |
| 9   | Jalon de fin de séance                               | À faire | …           |

---

## Étape 1 : Organisation du binôme

- [`Terminé`] Contexte et nom du projet choisis
- [`Terminé`] Dépôt Git partagé créé, les deux membres y ont accès
- [`Terminé`] `.gitignore` en place (au minimum `vendor/`)
- [`Terminé`] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :**
- contexte et nom : ETU003916 et ETU004386
- depot git et .gitnore : ETU003916
- regle de travail : ETU003916 et ETU004386

**Difficultés rencontrées :** aucun

---

## Étape 2 : Environnement

- [`Terminé`] PHP installé (version : …)
- [`Terminé`] Composer installé (version : …)
- [`Terminé`] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [`Terminé`] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** aucun

---

## Étape 3 : Premier « Hello » avec Flight

- [`Terminé`] FlightPHP installé
- [`Terminé`] Une première route répond dans le navigateur
- [`Terminé`] Choix de départ : ~~minimal~~ / squelette (barrer la mention inutile)
- [`Terminé`] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**
la requete arrive dans le navigateur (exemple : localhost:8000/posts),
flight cherhce la route correspondante dans `app/config/route.php`.
La route appel le controller associer, le controller fait ce qu'il a à faire et retourne la reponse (render si une page)

---

## Étape 4 : Cahier des charges et note de recherche

- [`Terminé`] Cahier des charges lu par les deux membres
- [`Terminé`] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [ ] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action                                           | Visiteur | Utilisateur | Gestionnaire | Administrateur |
| :----------------------------------------------- | :------: | :---------: | :----------: | :------------: |
| Connexion à l'application                        |   oui    |     oui     |     oui      |      oui       |
| Lecture catalogue (liste et détail)              |   oui    |     oui     |     oui      |      oui       |
| Ajout / modification d'articles et prix          |   non    |     non     |     oui      |      non       |
| Suppression / archivage d'articles               |   non    |     non     |     oui      |      non       |
| Consultation de l'état des stocks                |   non    |     oui     |     oui      |      non       |
| Entrée de stock / réapprovisionnement            |   non    |     non     |     oui      |      non       |
| Ajustement d'inventaire (pertes, casse)          |   non    |     non     |     oui      |      non       |
| Gestion des fournisseurs                         |   non    |     non     |     oui      |      non       |
| Création et saisie d'une commande                |   non    |     oui     |     oui      |      non       |
| Modification d'une commande en brouillon         |   non    |     oui     |     oui      |      non       |
| Consultation de ses propres commandes            |   non    |     oui     |     oui      |      non       |
| Consultation de toutes les commandes             |   non    |     non     |     oui      |      oui       |
| Consultation des tableaux de bord (CA, marges)   |   non    |     non     |     oui      |      non       |
| Gestion des comptes utilisateurs (créer/bloquer) |   non    |     non     |     non      |      oui       |
| Attribution des rôles et permissions             |   non    |     non     |     non      |      oui       |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
| ----- | ----------------------- | ---------------- |
| …     | …                       | …                |

---

## Étape 5 : Modèle de données et base SQLite

- [ ] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [ ] Fichier `schema.sql` écrit
- [ ] Fichier `seed.sql` avec des données de démonstration
- [ ] Base SQLite créée à partir des scripts
- [ ] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

…

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction                                            | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------- | ---- | ---- | -------------------------------------- |
| Liste                                               | [ ]  | …    | …                                      |
| Pagination                                          | [ ]  | …    | …                                      |
| Détail                                              | [ ]  | …    | …                                      |
| Page 404 pour un identifiant inexistant             | [ ]  | …    | …                                      |
| Formulaire de création avec validation côté serveur | [ ]  | …    | …                                      |
| Modification                                        | [ ]  | …    | …                                      |
| Suppression avec confirmation                       | [ ]  | …    | …                                      |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction                             | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------ | ---- | ---- | -------------------------------------- |
| Inscription                          | [ ]  | …    | …                                      |
| Connexion avec mot de passe haché    | [ ]  | …    | …                                      |
| Déconnexion                          | [ ]  | …    | …                                      |
| Protection des pages selon le rôle   | [ ]  | …    | …                                      |
| Contrôle des droits sur chaque route | [ ]  | …    | …                                      |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
| ---- | ----- | ------- | ------------- | -------- |
| …    | …     | …       | …             | …        |

---

## Répartition globale du travail

| Membre   | Principales contributions |
| -------- | ------------------------- |
| Membre 1 | …                         |
| Membre 2 | …                         |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …

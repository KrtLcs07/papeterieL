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
| 5   | Modèle de données et base SQLite                     | À faire | 07-12-2026  |
| 6   | Première entité de bout en bout (clients)            | À faire | 07-12-2026  |
| 7   | Authentification et rôles                            | À faire | 08-12-2026  |
| 8   | Maquettes et retours visuels                         | À faire | 08-12-2026  |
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
- [x] Réponses aux pistes de recherche commencées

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

| Piste                                                             | Réponse en 3 à 5 lignes                                                                                                                                                                                                                       | Source consultée                                           |
| ----------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------- |
| Comment stocker un mot de passe en sécurité ?                     | Un mot de passe ne doit jamais être stocké en clair, on utilise une fonction de hachage à sens unique ,par exemple : password_hash() en php                                                                                                   | OWASP — Password Storage , documentation php, Mr Rojo      |
| Session ou jeton : quelle différence ?                            | une session repose sur un identifiant stocké , les données de l'utilisateur sont dans le serveur à l'inverse un jeton (JTW) est autonome: il contient directement des infos stockées coté client ;dans notre cas , la session est plus simple | recherche google                                           |
| Authentification et autorisation : quelle différence ?            | L'authentification vérifie qui tu es (e-mail et mot de passe). L'autorisation vérifie ce que tu as le droit de faire (selon ton rôle). On se connecte d'abord, puis le système regarde les droits.                                            | OWASP — Authorization Cheat Sheet                          |
| Où vérifier les droits ?                                          | Toujours côté serveur, à chaque requête. Cacher un bouton ne suffit pas, car on peut taper l'adresse à la main. Dans FlightPHP, on le fait dans un middleware avant le contrôleur.                                                            | OWASP — Authorization Cheat Sheet, documentation FlightPHP |
| Que désigne une route ?                                           | Une route relie une adresse (par exemple `/clients`) à un morceau de code qui répond. Elle précise aussi la méthode (GET pour afficher, POST pour envoyer). Chaque écran a donc sa propre adresse.                                            | Documentation FlightPHP — Routing                          |
| Comment traiter une adresse inexistante ?                         | Le serveur répond avec le code 404. On affiche une page « Page introuvable » avec un lien pour revenir à l'accueil.                                                                                                                           | MDN — Code 404, documentation FlightPHP                    |
| Pagination côté client ou côté serveur ?                          | Côté client, on charge tout puis on découpe, ce qui est lent avec beaucoup de lignes. Côté serveur, on demande seulement la page voulue à la base. Nous choisissons le côté serveur.                                                          | Documentation SQLite — LIMIT                               |
| Comment trier et filtrer sans tout charger ?                      | On laisse la base faire le travail dans la requête SQL : `ORDER BY` pour trier, `WHERE` ou `LIKE` pour chercher, `LIMIT` pour la page. Les choix sont gardés dans l'adresse (`?page=2&tri=nom`).                                              | Documentation SQLite, documentation PHP (PDO)              |
| En quoi consiste le problème N+1 ?                                | On fait 1 requête pour la liste, puis 1 requête de plus pour chaque ligne. Avec 100 commandes, cela fait 101 requêtes, donc la page devient lente. On l'évite avec une jointure (`JOIN`).                                                     | Documentation SQLite — JOIN                                |
| Comment réagir à un identifiant inexistant ?                      | On vérifie que l'élément existe avant de l'afficher. S'il n'existe pas, on affiche une page 404 claire au lieu d'une erreur.                                                                                                                  | MDN — Code 404, documentation FlightPHP                    |
| Où valider les données ?                                          | Côté navigateur pour aider l'utilisateur, mais surtout côté serveur, car le navigateur se contourne facilement. Le serveur vérifie les champs vides, le format et la longueur.                                                                | OWASP — Input Validation Cheat Sheet                       |
| Comment éviter le double envoi ?                                  | On désactive le bouton après le premier clic. On ajoute aussi un jeton unique dans le formulaire (jeton CSRF). Après l'envoi, on redirige vers une autre page.                                                                                | OWASP — CSRF Prevention Cheat Sheet                        |
| Suppression logique ou définitive ?                               | La suppression définitive efface la ligne pour toujours. La logique garde la ligne mais la marque « supprimée » (colonne `deleted_at`), donc on peut la restaurer. Pour les clients et commandes, la logique est plus prudente.               | Documentation SQLite                                       |
| Que devient une donnée liée ?                                     | Sans règle, elle devient orpheline (une commande sans client). Une clé étrangère empêche de supprimer un client qui a des commandes. On peut aussi choisir de tout supprimer en cascade, mais avec prudence.                                  | Documentation SQLite — Foreign Keys                        |
| Quels indicateurs pour ce métier ?                                | Pour une papeterie : le chiffre d'affaires du mois, le nombre de commandes, les produits en rupture de stock et les produits les plus vendus. On indique toujours la période.                                                                 | Cours de Mr Rojo                                           |
| Quel graphique pour quelle donnée ?                               | Une courbe pour une évolution dans le temps (ventes par jour). Des barres pour comparer des catégories (ventes par produit). Le camembert seulement avec peu de parts.                                                                        | Documentation Chart.js                                     |
| Quelles modifications demandent une vérification supplémentaire ? | Le changement de mot de passe et d'e-mail demandent de retaper le mot de passe actuel. Cela protège si une session reste ouverte sur un autre ordinateur. Le rôle ne se modifie jamais depuis le profil.                                      | OWASP — Authentication Cheat Sheet                         |
| Quels états prévoir pour chaque écran ?                           | Quatre états : chargement, succès, erreur et liste vide. Pour la liste vide, on affiche un message qui explique quoi faire.                                                                                                                   | Cours de Mr Rojo                                           |
| Comment présenter une erreur sans détail technique ?              | On affiche une phrase simple comme « Une erreur est survenue, réessayez ». Le détail technique va dans un fichier de journal. On ne montre jamais la requête SQL à l'utilisateur.                                                             | OWASP — Error Handling Cheat Sheet                         |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x]Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**
Entités : utilisateur, client, categorie, produit, commandes, commandeslignes 
clés : clé primaire `id` pour chaque table ; clés étrangères pour relier les tables (id_categorie, id_client, id_utilisateur, id_commande, id_produit)
contraintes : NOT NULL, UNIQUE (email, nom de catégorie) et valeurs par défaut
suppression logique : oui pour clients, produits et commandes (colonne date_suppression)
**Difficultés rencontrées :** creation des tables , trouver les attributs correspondant à chaque table ,facon d ecrire en sqlite.

---
## Étape 6 : Première entité de bout en bout (clients)

| Fonction                                            | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------- | ---- | ---------- | -------------------------------------- |
| Liste                                               | [x]  | 07-12-2026 | ETU004386                              |
| Pagination                                          | [x]  | 07-12-2026 | ETU004386                              |
| Détail                                              | [x]  | 07-12-2026 | ETU004386                              |
| Page 404 pour un identifiant inexistant             | [x]  | 07-12-2026 | ETU004386                              |
| Formulaire de création avec validation côté serveur | [x]  | 07-12-2026 | ETU004386                              |
| Modification                                        | [x]  | 07-12-2026 | ETU004386                              |
| Suppression avec confirmation                       | [x]  | 07-12-2026 | ETU004386                              |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

On a mis une route par écran et un seul contrôleur pour les clients, avec des vues Twig.
La validation se fait côté serveur (nom obligatoire, e-mail valide) et le formulaire garde ce que l'utilisateur a tapé en cas d'erreur.
La liste est paginée avec 10 clients par page, et un identifiant inexistant affiche « Client introuvable ».
La suppression demande une confirmation et ne fait que marquer le client comme supprimé, pour garder l'historique.
---

## Étape 7 : Authentification et rôles

| Fonction                             | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------ | ---- | ---------- | -------------------------------------- |
| Inscription                          | [x]  | 08-12-2026 | ETU003916                              |
| Connexion avec mot de passe haché    | [x]  | 08-12-2026 | ETU003916                              |
| Déconnexion                          | [x]  | 08-12-2026 | ETU003916                              |
| Protection des pages selon le rôle   | [x]  | 08-12-2026 | ETU003916                              |
| Contrôle des droits sur chaque route | [x]  | 08-12-2026 | ETU003916                              |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

On a essayer de changer modifier directement l'adresse à un route uniquement accessible par un admin en étant connecté en tant qu'utilisateur
simple, l'erreur 403 de non autorisation s'est affiché

---

## Étape 8 : Maquettes et retours visuels

- [x] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …
Les maquettes sont dans docs/maquettes.md
Couleurs : bleu foncé pour le menu et les boutons, vert pour le succès, rouge pour l'erreur. Contraste d'au moins 4,5:1 entre texte et fond (WCAG 2.1, critère 1.4.3).
Police : une seule police sans empattement, 16 px pour le texte, titres en gras.
Composants réutilisés : bouton, champ, tableau, message, pagination.
Messages : toujours en haut de la page, sous le menu.
---

## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

5d6d3737c554864cda35ab864e19f871e2fbc74d

## Journal de séance

Une ligne par séance de travail.

| Date                    | Durée | Réalisé                                                                                                                               | Reste à faire                         | Blocages                                           |
| ----------------------- | ----- | ------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------- | -------------------------------------------------- |
| 07-12-2026 (après-midi) | 3h    | Lucas : projet Flight initialisé, fichier d'avancement, étapes 1 à 3, droits et rôles                                                 | Cahier des charges, modèle de données | aucun                                              |
| 07-12-2026 (soir)       | 3h    | Étape 4 (note de recherche), `schema.sql`, `seeds.sql`, schéma du modèle, liste des clients avec pagination, détail, étape 6 complète | Maquettes, authentification           | Écrire le SQL pour SQLite                          |
| 08-12-2026 (matin)      | …     | Lucas : routes groupées, connexion, inscription, rôle en session, contrôle d'accès.                                                   |
| 08-12-2026              | 2h30  | étape 8 (messages, bouton désactivé), README dans `docs/`                                                                             | Étape 7 à finir et à tester, étape 9  | PHPStan : 10 erreurs `Engine<object>` du squelette |
---

## Répartition globale du travail

| Membre   | Principales contributions                                                                                                                                                                                                                                                                          |
| -------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Membre 1 | initialisation du projet Flight, étapes 1 à 3 (organisation, environnement, premier « Hello »), droits et rôles, étape 7 (connexion, inscription, session, contrôle d'accès)                                                                                                                       |
| Membre 2 | Étape 4 (cahier des charges, note de recherche), base de données (`schema.sql`, `seeds.sql`, schéma du modèle), étape 6 (gestion des clients : liste, pagination, détail, formulaire, modification, suppression), étape 8 (maquettes, messages de succès et d'erreur, retour après action), README |
---

## Bilan du binôme

**Points réussis :** étapes 1 à 6 et 9 terminées : environnement, base SQLite (schéma et données de démonstration), gestion complète des clients , maquettes et retours visuels. L'étape 7 (authentification et rôles)  en cours de finalisation.

**Difficultés principales du projet :** faire la maquette, envisager quelque chose qui n'existe pas encore, création des fonctions. Les messages de succès ne s'affichaient pas à cause des accents dans l'adresse. PHPStan signale 10 erreurs de commentaires `Engine<object>` venant du squelette.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :**
- Routes : la route récupère le contrôleur, qui envoie les données dans la vue.
- Données envoyées : un formulaire envoie ses champs en POST, lus par le contrôleur, et validés côté serveur.
- Accès à la base : les modèles lisent et écrivent dans SQLite, et la suppression est logique (`date_suppression`).

**Points à reprendre avec l'enseignant :** création de la base SQLite (ajout et modification comme dans MySQL) : `php runway migrate` n'applique pas `schema.sql`, comment faire évoluer la base proprement ?
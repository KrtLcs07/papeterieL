# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ                                       | Valeur                                       |
| ------------------------------------------- | -------------------------------------------- |
| Membre 1 (user git)                         | RAKOTOMILIARISON Lucas                       |
| ETU 1 (numéro étudiant du membre 1)         | ETU003916                                    |
| Membre 2 (user git)                         | laeticiaran1029-dev                          |
| ETU 2 (numéro étudiant du membre 2)         | ETU004386                                    |
| Contexte choisi (gargote, papeterie, autre) | papeterie                                    |
| Nom du projet                               | papeterieL                                   |
| Adresse du dépôt Git                        | (https://github.com/KrtLcs07/papeterieL.git) |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [x] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| #   | Étape                                         | Statut  | Date de fin |
| --- | --------------------------------------------- | ------- | ----------- |
| 1   | Produits et catégories                        | À faire | …           |
| 2   | Commandes et lignes de commande               | À faire | …           |
| 3   | Tri, recherche et filtres                     | À faire | …           |
| 4   | Formulaires complets                          | À faire | …           |
| 5   | Suppression logique et suppression définitive | À faire | …           |
| 6   | Tableau de bord                               | À faire | …           |
| 7   | Profil et paramètres                          | À faire | …           |
| 8   | Navigation et retours à l'utilisateur         | À faire | …           |
| 9   | Design finalisé                               | À faire | …           |
| 10  | Jalon final et démonstration                  | À faire | …           |

---

## Étape 1 : Produits et catégories

| Fonction                                                           | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------------------ | ---- | ---------- | -------------------------------------- |
| Tables `Category` et `Product` ajoutées au schéma                  | [x]  | 08/12/2026 | ETU2                                   |
| Liste des produits avec leur catégorie                             | [x]  | 08/12/2026 | ETU2                                   |
| Détail d'un produit                                                | [x]  | 08/12/2026 | ETU2                                   |
| Création et modification d'un produit (prix, stock, catégorie)     | [x]  | 08/12/2026 | ETU2                                   |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | []   | 08/12/2026 | ETU2                                   |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

Chaque produit référence sa catégorie par une clé étrangère `id_categorie` vers `categories(id)`, pour ne stocker le nom de la catégorie qu'une seule fois. Le prix est un réel `NOT NULL` et le stock un entier `NOT NULL` avec `0` par défaut. Les valeurs négatives sont refusées par la validation côté serveur (`ValidationProduit`). La suppression est logique (colonne `date_suppression`) pour garder l'historique des commandes.


…

---

## Étape 2 : Commandes et lignes de commande

| Fonction                                                                  | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------------------------- | ---- | ---- | -------------------------------------- |
| Tables `Order` et `OrderLine` ajoutées au schéma                          | [ ]  | …    | …                                      |
| Création d'une commande avec plusieurs lignes                             | [ ]  | …    | …                                      |
| Prix unitaire copié dans la ligne (`unit_price`)                          | [ ]  | …    | …                                      |
| Total de la commande recalculé à chaque modification des lignes           | [ ]  | …    | …                                      |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [ ]  | …    | …                                      |
| Liste et détail d'une commande avec le client et les lignes               | [ ]  | …    | …                                      |
| Un utilisateur ne modifie que ses propres commandes                       | [ ]  | …    | …                                      |
| Annulation d'une commande par le gestionnaire                             | [ ]  | …    | …                                      |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

…

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

…

---

## Étape 3 : Tri, recherche et filtres

| Fonction                                                              | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------------------------- | ---- | ---------- | -------------------------------------- |
| Tri par colonne sur l'ensemble des données (côté serveur)             | [x]  | 09/12/2026 | ETU 1 et ETU 2                         |
| Recherche textuelle avec délai de déclenchement                       | [x]  | 09/12/2026 | ETU 1 et ETU 2                         |
| Filtres (statut, date, catégorie)                                     | [ ]  | 10/12/2026 | ETU 1                                  |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x]  | 09/12/2026 | ETU 1 et ETU 2                         |
| Message clair quand aucun résultat ne correspond                      | [x]  | 09/12/1016 | ETU 2                                  |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**
Le menu envoie son choix dans l'adresse (`?categorie=2`), car le formulaire utilise la méthode GET.
Le contrôleur convertit ce paramètre en entier, ajoute `AND p.id_categorie = ?` à la requête SQL et passe la valeur à part, en paramètre.
SQLite ne renvoie que les produits de cette catégorie, et la vue réaffiche la liste avec le même choix sélectionné.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …

Test sur une copie de la base avec 10 000 puis 100 000 clients (requêtes de la liste des clients, mesurées sous PHP 8.5.8 avec SQLite).
Avec 100 000 clients, le cas courant (page 1, tri par id) prend 0,2 ms, la page 1 triée par nom 13 ms, et une recherche 45 ms.
Le pire cas est la dernière page triée par nom : 654 ms, car il n'y a pas d'index sur `nom` et SQLite doit trier toute la table puis sauter 100 000 lignes (`OFFSET`).

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [x] Protection contre le double envoi (bouton désactivé ou jeton)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire           | Règles de validation                                                                                        | Message d'erreur affiché                                                                     |
| -------------------- | ----------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| Client               | Nom obligatoire (≤ 100) ; prénom ≤ 100 ; email valide (≤ 150) ; téléphone 6 à 20 caractères ; adresse ≤ 255 | Le nom est obligatoire. / L'adresse e-mail n'est pas valide. / Le téléphone n'est pas valide |
| Produit              | Nom obligatoire (≤ 100) ; prix ≥ 0 ; stock entier ≥ 0 ; catégorie existante ; description ≤ 500             | Le prix doit être un nombre positif ou nul. / Choisissez une catégorie valide.               |
| Connexion            | Email et mot de passe obligatoires                                                                          | Veuillez remplir tous les champs. / Email ou mot de passe incorrect.                         |
| Inscription          | Nom, prénom, email, mot de passe obligatoires ; email unique                                                | Veuillez remplir tous les champs. / Cet email est déjà utilisé.                              |
| Création de commande | Client actif facultatif; au moins un produit actif; quantité entière > 0; jeton CSRF valide                 | Sous le client, le produit ou la quantité concernés                                          |
| Filtres de commande  | Recherche limitée à 100 caractères; statut autorisé; dates réelles au format AAAA-MM-JJ et plage cohérente  | Sous recherche, statut et dates                                                              |
| Statut manager       | Statut dans la liste autorisée et jeton CSRF valide                                                         | Sous le sélecteur; choix conservé                                                            |
| Décision utilisateur | Seulement « validée » ou « annulée » et jeton CSRF valide                                                   | Près des boutons de décision                                                                 |
| Déconnexion          | Jeton CSRF de session vérifié; aucune donnée métier                                                         | Réponse 403 explicite si le jeton est invalide                                               |

---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `deleted_at` présent sur les entités concernées
- [x] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [x] Les listes et les recherches ignorent les lignes supprimées
- [x] Suppression définitive réservée à l'administrateur
- [x] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

Un client ou un produit qui a des commandes ne peut pas être supprimé définitivement : un message d'erreur s'affiche. On peut seulement le supprimer « logiquement » (il disparaît des listes mais reste en base). Seul l'administrateur peut faire la suppression définitive.



---

## Étape 6 : Tableau de bord
| Fonction                                                                          | Fait                        | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------------------------------------- | --------------------------- | ---- | -------------------------------------- |
| Commandes du jour (nombre de commandes créées aujourd'hui)                        | `Bloqué` : attend l'étape 2 | …    | …                                      |
| Chiffre d'affaires (somme des commandes validées ou livrées)                      | `Bloqué` : attend l'étape 2 | …    | …                                      |
| Commandes en attente (statut `validee`, pas encore livrées)                       | `Bloqué` : attend l'étape 2 | …    | …                                      |
| Choix de la période (7, 30 ou 90 jours)                                           | `Bloqué` : attend l'étape 2 | …    | …                                      |
| Graphique d'évolution : barres par jour, en SVG                                   | `Bloqué` : attend l'étape 2 | …    | …                                      |
| Totaux identiques à ceux des listes (mêmes statuts, commandes supprimées exclues) | `Bloqué` : attend l'étape 2 | …    | …                                      |

**Type de graphique choisi et justification :** …

**Requête SQL principale du tableau de bord (à coller) :**

```sql
…
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil
- [x] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** on envoie un champ role=admin dans les requêtes du profil et du mot de passe (test PHPUnit ProfilControllerTest). Le rôle en base reste utilisateur dans les deux cas.

---

## Étape 8 : Navigation et retours à l'utilisateur

- [ ] Fil d'Ariane sur les écrans de détail et de formulaire
- [ ] Retour arrière et rafraîchissement sans perte de contexte
- [x] Message de succès et d'erreur après chaque action
- [x] Indicateur de chargement ou retour visuel après une action
- [x] État « liste vide » avec consigne
- [x] Aucune trace technique affichée à l'utilisateur
- [x] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** …
apres le test , la barre de recherche suggere "client4" c est l exemple que j ai pris , quand j ecris client .

---

## Étape 9 : Design finalisé

- [ ] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [ ] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [ ] S'inscrire, puis se connecter
- [ ] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [ ] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [ ] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
| ----- | ------------- | ----------------------- | ---------------------- | ----------------------------------- |
| …     | …             | …                       | …                      | …                                   |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
| ---- | ----- | ------- | ------------- | -------- |
| …    | …     | …       | …             | …        |

---

## Répartition globale du travail

| Membre           | Principales contributions |
| ---------------- | ------------------------- |
| Membre 1 (ETU 1) | …                         |
| Membre 2 (ETU 2) | …                         |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …

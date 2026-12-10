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

| Fonction                                                           | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------------------ | ---- | ---- | -------------------------------------- |
| Tables `Category` et `Product` ajoutées au schéma                  | [ ]  | …    | …                                      |
| Liste des produits avec leur catégorie                             | [ ]  | …    | …                                      |
| Détail d'un produit                                                | [ ]  | …    | …                                      |
| Création et modification d'un produit (prix, stock, catégorie)     | [ ]  | …    | …                                      |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [ ]  | …    | …                                      |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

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

| Fonction                                                              | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------------------------- | ---- | ---- | -------------------------------------- |
| Tri par colonne sur l'ensemble des données (côté serveur)             | [x]  | …    | …                                      |
| Recherche textuelle avec délai de déclenchement                       | [x]  | …    | …                                      |
| Filtres (statut, date, catégorie)                                     | [ ]  | …    | …                                      |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x]  | …    | …                                      |
| Message clair quand aucun résultat ne correspond                      | [x]  | …    | …                                      |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

Le formulaire GET transmet la recherche, le statut et les dates dans l'URL; les liens d'en-tête y conservent aussi le tri.
`CommandeController` valide ces valeurs, limite les colonnes de tri à une liste autorisée et impose au simple utilisateur ses propres brouillons.
ActiveRecord ajoute les filtres SQL avec paramètres liés, applique `ORDER BY` en base, puis transmet les résultats à la vue Twig.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …

---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [x] Protection contre le double envoi (bouton désactivé ou jeton)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire (hors CRUD client) | Règles de validation | Message d'erreur affiché |
| ----------------------------- | -------------------- | ------------------------ |
| Connexion | E-mail obligatoire et valide; mot de passe obligatoire; identifiants vérifiés côté serveur | Sous l'e-mail ou le mot de passe |
| Inscription | Nom/prénom non vides après trim; e-mail valide et unique; mot de passe obligatoire | Sous chaque champ invalide; nom, prénom et e-mail conservés |
| Création de commande | Client actif facultatif; au moins un produit actif; quantité entière > 0; jeton CSRF valide | Sous le client, le produit ou la quantité concernés |
| Filtres de commande | Recherche limitée à 100 caractères; statut autorisé; dates réelles au format AAAA-MM-JJ et plage cohérente | Sous recherche, statut et dates |
| Statut manager | Statut dans la liste autorisée et jeton CSRF valide | Sous le sélecteur; choix conservé |
| Décision utilisateur | Seulement « validée » ou « annulée » et jeton CSRF valide | Près des boutons de décision |
| Déconnexion | Jeton CSRF de session vérifié; aucune donnée métier | Réponse 403 explicite si le jeton est invalide |

---

## Étape 5 : Suppression logique et suppression définitive

- [ ] Champ `deleted_at` présent sur les entités concernées
- [ ] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [ ] Les listes et les recherches ignorent les lignes supprimées
- [ ] Suppression définitive réservée à l'administrateur
- [ ] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

…

---

## Étape 6 : Tableau de bord

| Fonction                                 | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ---------------------------------------- | ---- | ---- | -------------------------------------- |
| Commandes du jour                        | [ ]  | …    | …                                      |
| Chiffre d'affaires                       | [ ]  | …    | …                                      |
| Commandes en attente                     | [ ]  | …    | …                                      |
| Choix de la période                      | [ ]  | …    | …                                      |
| Graphique d'évolution adapté à la donnée | [ ]  | …    | …                                      |
| Totaux identiques à ceux des listes      | [ ]  | …    | …                                      |

**Type de graphique choisi et justification :** …

**Requête SQL principale du tableau de bord (à coller) :**

```sql
…
```

---

## Étape 7 : Profil et paramètres

- [ ] Modification du nom et de l'e-mail
- [ ] Changement de mot de passe avec saisie de l'ancien
- [ ] Aucun champ « rôle » accepté dans une requête de profil
- [ ] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** …

---

## Étape 8 : Navigation et retours à l'utilisateur

- [ ] Fil d'Ariane sur les écrans de détail et de formulaire
- [ ] Retour arrière et rafraîchissement sans perte de contexte
- [ ] Message de succès et d'erreur après chaque action
- [ ] Indicateur de chargement ou retour visuel après une action
- [ ] État « liste vide » avec consigne
- [ ] Aucune trace technique affichée à l'utilisateur
- [ ] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** …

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

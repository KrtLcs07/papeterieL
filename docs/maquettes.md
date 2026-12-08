# Maquettes de l'interface : PapeterieL


## Légende

| Symbole        | Signification          |
| -------------- | ---------------------- |
| `[_______]`    | Champ de saisie        |
| `[ Texte ]`    | Bouton                 |
| `[Choix v]`    | Liste déroulante       |
| `*`            | Champ obligatoire      |
| `(!)`          | Message d'erreur       |
| `(v)`          | Message de succès      |
| `< 1 2 3 >`    | Pagination             |

---

## Menu selon le rôle

| Rôle           | Menu                                                            |
| -------------- | --------------------------------------------------------------- |
| Visiteur       | Connexion · Inscription                                         |
| Utilisateur    | Clients · Commandes · Profil · Déconnexion                      |
| Gestionnaire   | Clients · Commandes · Produits · Tableau de bord · Profil · Déconnexion |
| Administrateur | Commandes · Comptes · Profil · Déconnexion                      |

---

## 1. Inscription

`/inscription` · Visiteur

```
+------------------------------------+
|  Créer un compte                   |
|  Nom complet *   [______________]  |
|  Email *         [______________]  |
|  (!) Email déjà utilisé            |
|  Mot de passe *  [________] [voir] |
|  Minimum 8 caractères              |
|  Confirmation *  [______________]  |
|  [         S'inscrire           ]  |
|  Déjà un compte ? Se connecter     |
+------------------------------------+
```

## 2. Connexion

`/connexion` · Visiteur

```
+------------------------------------+
|  Connexion                         |
|  Email *         [______________]  |
|  Mot de passe *  [______________]  |
|  (!) E-mail ou mot de passe        |
|      incorrect                     |
|  [         Se connecter         ]  |
|  Pas de compte ? S'inscrire        |
+------------------------------------+
```

## 3. Liste des clients

`/clients` · Utilisateur, Gestionnaire

```
+----------------------------------------------------------+
| MENU : Clients | Commandes | Profil     Jean (Utilisateur)|
+----------------------------------------------------------+
| (v) Client ajouté avec succès                      [x]   |
| Clients                         [ + Nouveau client ]     |
| Recherche [__________] [OK]                              |
| +----+---------+-----------------+--------------------+  |
| | ID | Nom v   | Email           | Actions            |  |
| | 1  | Rakoto  | rakoto@mail.com | Voir Modif Suppr   |  |
| | 2  | Rabe    | rabe@mail.com   | Voir Modif Suppr   |  |
| +----+---------+-----------------+--------------------+  |
|              < 1  2  3 >                                 |
|  (liste vide : « Aucun client pour le moment »)          |
+----------------------------------------------------------+
```



## 4. Détail client

`/clients/@id`

```
+------------------------------------------+
| < Retour           Rakoto Jean           |
| Email : ...   Téléphone : ...            |
| Adresse : ...                            |
| [ Modifier ]  [ Supprimer ]              |
|                                          |
| Commandes de ce client                   |
| +----+------------+---------+            |
| | N° | Date       | Total   |            |
| | 12 | 07-12-2026 | 45 000  |            |
| +----+------------+---------+            |
+------------------------------------------+
  Suppression : « Supprimer ce client ? [Annuler] [Oui] »
```

## 5. Produits

`/produits` · Gestionnaire (les autres rôles : lecture seule)

```
+----------------------------------------------------------+
| Produits                         [ + Nouveau produit ]   |
| Recherche [________]  Catégorie [Toutes v]  [Filtrer]    |
| +----+------------------+-----------+-------+---------+  |
| | ID | Nom              | Prix (Ar) | Stock | Actions |  |
| | 1  | Cahier 100 pages |   1 500   |  120  | Modif   |  |
| | 2  | Stylo bleu       |     500   |    0  | Modif   |  |
| +----+------------------+-----------+-------+---------+  |
|              < 1  2 >                                    |
+----------------------------------------------------------+
```

## 6. Commandes

`/commandes` (liste) · `/commandes/nouvelle` (création)

```
+----------------------------------------------------------+
| Commandes                       [ + Nouvelle commande ]  |
| Statut [Tous v]                 [Filtrer]                |
| +----+------------+---------+---------+-----------+      |
| | N° | Date       | Client  | Total   | Statut    |      |
| | 15 | 08-12-2026 | Rakoto  | 12 500  | Brouillon |      |
| | 12 | 07-12-2026 | Rabe    | 45 000  | Validée   |      |
| +----+------------+---------+---------+-----------+      |
+----------------------------------------------------------+

+----------------------------------------------------------+
| Nouvelle commande                                        |
| Client * [Choisir v]                                     |
| Produit [Cahier v]  Qté [10]  Sous-total 15 000      [x] |
| Produit [Stylo v]   Qté [ 5]  Sous-total  2 500      [x] |
| [ + Ajouter une ligne ]              Total : 17 500 Ar   |
| [ Enregistrer ]  [ Annuler ]                             |
+----------------------------------------------------------+
```

## 7. Tableau de bord

`/tableau-de-bord` · Gestionnaire

```
+----------------------------------------------------------+
| Tableau de bord                  Période [Déc. 2026 v]   |
| +--------------+ +--------------+ +--------------+       |
| | CA du mois   | | Commandes    | | En rupture   |       |
| | 1 250 000 Ar | |     48       | |      3       |       |
| +--------------+ +--------------+ +--------------+       |
| Ventes par jour (courbe)                                 |
|   |      *   *                                           |
|   |  *  *  *   *                                         |
|   +------------------ jours                              |
+----------------------------------------------------------+
```


## 8. Comptes

`/comptes` · Administrateur

```
+-------------------------------------------------------------+
| Comptes                                                     |
| +----+-------+------------+-----------------+-------------+ |
| | ID | Nom   | Email      | Rôle            | Actions     | |
| | 1  | Admin | a@mail.com | Administrateur  | -           | |
| | 2  | Jean  | j@mail.com | [Utilisateur v] | Bloquer     | |
| +----+-------+------------+-----------------+-------------+ |
+-------------------------------------------------------------+
```


---


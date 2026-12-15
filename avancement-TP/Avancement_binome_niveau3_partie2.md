# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme
| Champ                                       | Valeur                                     |
| ------------------------------------------- | ------------------------------------------ |
| Membre 1 (user git)                         | RAKOTOMILIARISON Lucas                     |
| ETU 1 (numéro étudiant du membre 1)         | ETU003916                                  |
| Membre 2 (user git)                         | laeticiaran1029-dev                        |
| ETU 2 (numéro étudiant du membre 2)         | ETU004386                                  |
| Contexte choisi (gargote, papeterie, autre) | papeterie                                  |
| Nom du projet                               | papeterieL                                 |
| Adresse du dépôt Git                        | https://github.com/KrtLcs07/papeterieL.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 3, partie 1 validée

- [x] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [x] Journal des actions sensibles consultable par l'administrateur
- [x] Historique des changements de statut visible dans le détail d'une commande
- [x] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** l'outil d'analyse PHPStan signale encore des erreurs de types ; les droits des rôles « gestionnaire » et « manager » sont à harmoniser ; les e-mails sont seulement simulés et leurs liens pointent vers `localhost:8000`.
---

## Vue d'ensemble

| #   | Étape                                    | Statut  | Date de fin |
| --- | ---------------------------------------- | ------- | ----------- |
| 1   | Corbeille et restauration                | Terminé | 11/12/2026  |
| 2   | Alertes du tableau de bord               | Terminé | 11/12/2026  |
| 3   | Préférences de l'utilisateur             | Terminé | 11/12/2026  |
| 4   | Gestion de la perte de connexion         | Terminé | 11/12/2026  |
| 5   | Contrôle qualité final                   | Terminé | 11/12/2026  |
| 6   | Jalon final du niveau 3 et démonstration | Terminé | 11/12/2026  |

---

## Étape 1 : Corbeille et restauration

| Fonction                                                                | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ----------------------------------------------------------------------- | ---- | ---------- | -------------------------------------- |
| Écran de la corbeille (éléments dont `deleted_at` est rempli)           | [x]  | 11/12/2026 | ETU 2                                  |
| Restauration d'un élément                                               | [x]  | 11/12/2026 | ETU 2                                  |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x]  | 11/12/2026 | ETU 2                                  |
| Restauration et suppression définitive écrites dans le journal          | [x]  | 11/12/2026 | ETU 2                                  |
| Règle appliquée aux données liées lors d'une restauration               | [x]  | 11/12/2026 | ETU 2                                  |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

Supprimer un client ne supprime pas ses commandes : elles restent en base, liées à lui. Le restaurer le fait simplement réapparaître dans les listes, sans toucher aux commandes. Cela préserve l'historique des ventes. La suppression définitive est refusée si l'élément figure dans une commande.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Non. Un vidage automatique pourrait effacer pour toujours des données encore utiles, sans que personne s'en rende compte. L'administrateur décide lui-même, et chaque suppression est écrite dans le journal.

---

## Étape 2 : Alertes du tableau de bord

| Fonction                                                           | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------------------ | ---- | ---------- | -------------------------------------- |
| Alerte de stock bas, avec un seuil défini                          | [x]  | 11/12/2026 | ETU 2                                  |
| Alerte de commandes en retard                                      | [x]  | 11/12/2026 | ETU 2                                  |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x]  | 11/12/2026 | ETU 2                                  |
| Lien de chaque alerte vers la liste filtrée correspondante         | [x]  | 11/12/2026 | ETU 2                                  |
| Calcul des alertes réalisé côté base de données                    | [x]  | 11/12/2026 | ETU 2                                  |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : valeur fixe, 5 unités ou moins.
- Critère d'une commande en retard : commande validée depuis plus de 3 jours et toujours pas livrée.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT COUNT(*) FROM produits WHERE date_suppression IS NULL AND stock <= 5
```

---

## Étape 3 : Préférences de l'utilisateur
| Fonction                                                                           | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ---------------------------------------------------------------------------------- | ---- | ---------- | -------------------------------------- |
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma             | [x]  | 11/12/2026 | ETU 2                                  |
| Choix de la langue (au moins deux langues pour les libellés principaux)            | [x]  | 11/12/2026 | ETU 2                                  |
| Activation et désactivation des notifications                                      | [x]  | 11/12/2026 | ETU 2                                  |
| Préférences enregistrées côté serveur                                              | [x]  | 11/12/2026 | ETU 2                                  |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x]  | 11/12/2026 | ETU 2                                  |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Un fichier par langue (`app/lang/fr.php` et `app/lang/en.php`), avec les mêmes clés. Les pages utilisent la clé, par exemple `t.clients`. C'est simple, sans bibliothèque en plus, et ajouter une langue revient à ajouter un fichier. Seuls les libellés principaux (menu et préférences) sont traduits.
---

## Étape 4 : Gestion de la perte de connexion
| Fonction                                                | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------------------------- | ---- | ---------- | -------------------------------------- |
| Message clair lorsqu'une requête échoue faute de réseau | [x]  | 11/12/2026 | ETU 2                                  |
| Saisie du formulaire conservée après l'échec            | [x]  | 11/12/2026 | ETU 2                                  |
| Bouton pour réessayer                                   | [x]  | 11/12/2026 | ETU 2                                  |
| Détection de l'état en ligne ou hors ligne              | [x]  | 11/12/2026 | ETU 2                                  |
| Aucun doublon créé lorsque l'utilisateur réessaie       | [x]  | 11/12/2026 | ETU 2                                  |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

Dans les outils du navigateur (F12, onglet Réseau, mode « Offline »), envoi du formulaire de création d'un client : un message s'affiche, rien n'est envoyé et la saisie reste. Après retour en ligne, le bouton « Réessayer » crée le client une seule fois.

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**
Le serveur peut recevoir la demande et créer l'élément, mais la réponse se perd à cause de la coupure.
L'utilisateur croit que cela a échoué et réessaie : le serveur crée alors un second élément.
Pour l'éviter, chaque formulaire porte un numéro unique, et le serveur refuse un numéro déjà reçu.

---

## Étape 5 : Contrôle qualité final

- [x] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [x] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [x] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [x] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [x] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** la protection contre les faux formulaires (CSRF) manque sur les pages des clients, des produits et du profil. Les e-mails ne sont pas réellement envoyés, et la page qui les affiche est accessible à tous en mode debug : elle doit être désactivée en production. La traduction est partielle et l'analyse PHPStan signale encore des erreurs de types.
---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [x] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [x] Vérifier une adresse e-mail à l'inscription
- [x] Changer le statut d'une commande et consulter son historique
- [x] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [x] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [x] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [x] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [x] Simuler une perte de connexion pendant un envoi de formulaire

**Adresse du dernier commit :** https://github.com/KrtLcs07/papeterieL/commit/1765b68

---
## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape                 | Outil utilisé | Demande faite (résumée)                                                | Vérification effectuée                                    | Modifications apportées au résultat                                                            |
| --------------------- | ------------- | ---------------------------------------------------------------------- | --------------------------------------------------------- | ---------------------------------------------------------------------------------------------- |
| 1. Corbeille          | claude        | Écran de la corbeille, restauration, suppression définitive, journal   | Tests automatisés et essai dans le navigateur             | Suppression définitive refusée si l'élément figure dans une commande                           |
| 2. Alertes            | claude        | Alertes de stock bas et de commandes en retard avec liens filtrés      | Tests automatisés et essai des liens                      | Ajout d'un filtre « stock bas » sur la liste des produits                                      |
| 3. Préférences        | claude        | Table des préférences, choix de la langue et des notifications         | Tests automatisés, affichage dans les deux langues        | Traduction limitée aux libellés principaux                                                     |
| 4. Perte de connexion | claude        | Message d'erreur, bouton « Réessayer », protection contre les doublons | Tests automatisés et coupure du réseau dans le navigateur | Ajout d'un numéro unique par envoi, refusé s'il est déjà reçu                                  |
| 5. Qualité            | claude        | Vérifier les secrets, les droits des routes et la création de la base  | Lecture des résultats, base recréée depuis les scripts    | Faiblesses connues ajoutées au README                                                          |
| Design                | claude        | Moderniser le CSS et les pages de détail                               | Aperçus et relecture dans le navigateur                   | Premier design refusé, refait avec les couleurs de la charte ; emojis remplacés par des icônes |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Pour améliorer le CSS, l'IA a d'abord proposé un design avec des couleurs prises sur un modèle externe, différentes de notre charte graphique. Nous l'avons repéré en regardant le résultat et en le comparant à `charte.md`. Nous avons demandé de le refaire en suivant la charte.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Un doublon peut apparaître quand le serveur a bien enregistré la demande mais que la réponse s'est perdue : l'utilisateur réessaie et l'élément est créé deux fois. On l'évite en donnant à chaque formulaire un numéro unique : si le serveur reçoit deux fois le même numéro, il refuse le second envoi.

---

## Journal de séance

Une ligne par séance de travail.

| Date       | Durée       | Réalisé                                                                                                   | Reste à faire                                                                                      | Blocages                                                                   |
| ---------- | ----------- | --------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------- |
| 11/12/2026 | environ 1 h | Corbeille, alertes, préférences, perte de connexion, contrôle qualité, nouveau design, fusion dans `main` | Protection CSRF sur les clients, les produits et le profil ; erreurs PHPStan ; traduction complète | Éditeur Vim ouvert pendant une fusion Git (fichier d'échange déjà présent) |

---

## Répartition du travail pour la partie 2

| Membre               | Principales contributions                                                                                           |
| -------------------- | ------------------------------------------------------------------------------------------------------------------- |
| Membre 1 (ETU003916) | Aucun commit sur la partie 2 ; Contrôle qualité final |
| Membre 2 (ETU004386) | Corbeille, alertes, préférences, perte de connexion, contrôle qualité, design et fusion dans `main`                 |

---

## Bilan final du projet

**Points réussis :** l'application couvre les clients, les produits et les commandes, avec des rôles, un journal des actions, une corbeille, des alertes et des préférences. Le design suit la charte et s'adapte au téléphone. Les 32 tests automatisés passent.

**Difficultés principales du projet :** gérer les droits de chaque rôle sur chaque route, respecter la politique de sécurité qui bloque les scripts en ligne, et fusionner nos branches Git.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** une route relie une adresse et une méthode (GET pour lire, POST pour modifier) à une fonction d'un contrôleur. Les données envoyées par un formulaire doivent toujours être vérifiées côté serveur. Les requêtes préparées protègent la base contre les injections SQL.

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** au niveau 3, nous avançons point par point : l'IA explique ce qu'elle propose, nous validons avant qu'elle modifie le code, puis nous testons.

**Points à reprendre avec l'enseignant :** la protection CSRF à généraliser, l'envoi réel des e-mails en production et la correction des erreurs signalées par PHPStan.
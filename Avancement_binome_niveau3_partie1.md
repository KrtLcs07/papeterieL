# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | RAKOTOMILIARISON Lucas |
| ETU 1 (numéro étudiant du membre 1) | ETU003916 |
| Membre 2 (user git) | laeticiaran1029-dev |
| ETU 2 (numéro étudiant du membre 2) | ETU004386 |
| Contexte choisi (gargote, papeterie, autre) | papeterie |
| Nom du projet | papeterieL |
| Adresse du dépôt Git | https://github.com/KrtLcs07/papeterieL.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [x] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [x] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** les droits des rôles « gestionnaire » et « manager » sont à harmoniser, et PHPStan signale encore des erreurs.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | À faire | … |
| 2 | Vérification de l'adresse e-mail | À faire | … |
| 3 | Journal des actions sensibles | À faire | … |
| 4 | Historique des changements de statut des commandes | À faire | … |
| 5 | Tests de sécurité de la partie 1 | À faire | … |
| 6 | Jalon de la partie 1 | À faire | … |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 11/12/2026 | ETU 2 |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 11/12/2026 | ETU 2 |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 11/12/2026 | ETU 2 |
| Page de saisie du nouveau mot de passe | [x] | 11/12/2026 | ETU 2 |
| Jeton à usage unique, invalidé après emploi | [x] | 11/12/2026 | ETU 2 |
| Message identique que le compte existe ou non | [x] | 11/12/2026 | ETU 2 |
| Limite du nombre de demandes par adresse ou par période | [x] | 11/12/2026 | ETU 2|

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 30 minutes. C'est assez pour ouvrir le message et changer son mot de passe, mais trop court pour qu'un lien oublié reste exploitable longtemps.
- Jeton stocké en clair ou haché, avec la raison : haché (SHA-256). Si quelqu'un accède à la base de données, il ne peut pas reconstituer les liens ni prendre les comptes.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : envoi simulé. Le lien est écrit dans `app/log/emails.log` et consultable sur la page `/emails-simules`, uniquement en mode debug. Cela évite de configurer un serveur d'e-mail.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Le jeton permet de changer le mot de passe sans connaître l'ancien : c'est comme une clé temporaire du compte.
S'il expire vite, un ancien message retrouvé par quelqu'un d'autre ne sert plus à rien.
S'il ne sert qu'une fois, personne ne peut réutiliser le lien pour changer à nouveau le mot de passe.
---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 11/12/2026 | ETU 2 |
| Lien de vérification envoyé à l'inscription | [x] | 11/12/2026 | ETU 2 |
| Renvoi possible du lien | [x] | 11/12/2026 | ETU 2 |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 11/12/2026 | ETU 2 |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 11/12/2026 | ETU 2 |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 11/12/2026 | ETU 2 |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**
Tant que son adresse n'est pas vérifiée, l'utilisateur peut se connecter et consulter, mais ne peut pas passer de commande. Cela évite les commandes faites avec une fausse adresse, sans bloquer tout le site.

---

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [x] | 11/12/2026 | ETU 2 |
| Connexions échouées enregistrées | [x] | 11/12/2026 | ETU 2 |
| Suppressions (logiques et définitives) enregistrées | [x] | 11/12/2026 | ETU 2 |
| Changements de rôle enregistrés | [x] | 11/12/2026 | ETU 2 |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 11/12/2026 | ETU 2 |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 11/12/2026 | ETU 2 |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 11/12/2026 | ETU 2 |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| Connexion échouée | Repérer quelqu'un qui essaie de deviner un mot de passe |
| Suppression logique | Savoir qui a retiré un client ou un produit des listes |
| Suppression définitive | Garder une trace d'une donnée effacée pour toujours |
| Changement de rôle | Contrôler qui a donné ou retiré des droits |
---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [x] | 10/12/2026 | ETU 1 |
| Enregistrement automatique à chaque changement de statut | [x] | 10/12/2026 | ETU 1 |
| Affichage chronologique dans le détail d'une commande | [x] | 10/12/2026 | ETU 1 |
| Transitions de statut autorisées définies et contrôlées côté serveur | [x] | 10/12/2026 | ETU 1 |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| Brouillon | Validée, Annulée | Utilisateur (sa propre commande) ou manager |
| Validée | Livrée, Annulée | Manager |
| Livrée | Aucun | — |
| Annulée | Aucun | — |
---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | Conforme : « Ce lien est invalide ou expiré » |
| Jeton de réinitialisation déjà utilisé | Refusé | Conforme : lien refusé à la deuxième utilisation |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Conforme : message identique, aucun lien créé |
| Plusieurs demandes rapprochées | Limite appliquée | Conforme : 3 liens maximum par heure |
| Accès au journal avec un compte non administrateur | Refus (403) | Conforme : page 403 |
| Changement de statut non autorisé par un utilisateur | Refus | Conforme : page 403 |

**Autres tests réalisés :** tests PHPUnit (31 réussis), dont le changement de rôle journalisé et son refus avec un jeton de formulaire invalide.
---

## Étape 6 : Jalon de la partie 1

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit : a9ff2d793adbc435761631a0a7789675016cfe8b**

---
## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 1 | Claude Code | Mot de passe oublié, point par point | Essais dans le navigateur | Code recopié à la main ; fichier vide et vue mal nommée corrigés ; page des e-mails simulés ajoutée |
| 2 | Claude Code | Vérification de l'adresse e-mail | Essais dans le navigateur, tests PHPUnit | Une partie recopiée à la main, une partie appliquée par l'IA à notre demande |
| 3 | Claude Code | Journal des actions et écran de changement de rôle | Tests PHPUnit, essais dans le navigateur | Les lignes des suppressions ajoutées à la main, le reste appliqué par l'IA |
| 4 | Claude Code | Historique des statuts et transitions autorisées | Tests PHPUnit, essais dans le navigateur | Code appliqué par l'IA après lecture de ses explications |
| 5 | Claude Code | Liste des tests de sécurité à effectuer | Tests réalisés dans le navigateur | Résultats notés dans la fiche |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Le code proposé fonctionnait dans le navigateur mais contenait des erreurs de types : par exemple, l'IA lisait les données du formulaire d'une manière que l'outil d'analyse PHPStan ne reconnaît pas. Nous l'avons repéré en lançant PHPStan, alors que les tests PHPUnit passaient tous.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12 | 2 h | Mot de passe oublié, vérification de l'e-mail, journal des actions, historique des statuts, tests de sécurité | Erreurs PHPStan, partie 2 | Contrôleur resté vide, méthode introuvable, nom de vue incorrect |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU003916) | historique des statuts, tests de sécurité |
| Membre 2 (ETU004386) | Mot de passe oublié, vérification de l'adresse e-mail, journal des actions, , tests de sécurité et README |

---

## Bilan de la partie 1

**Points réussis :** Les quatre fonctions marchent : réinitialisation du mot de passe, vérification de l'adresse, journal réservé à l'administrateur et historique des commandes avec des changements de statut contrôlés.

**Difficultés principales :** Relier correctement les fichiers entre eux (route, contrôleur, vue) : un nom différent ou une fonction oubliée suffit à bloquer la page. Il fallait aussi mettre à jour la base existante en plus du fichier `schema.sql`.

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** Un lien de réinitialisation est comme une clé temporaire du compte. On ne garde que son empreinte dans la base, il expire vite et ne sert qu'une fois. On affiche aussi le même message que le compte existe ou non, pour ne pas révéler qui est inscrit.

**Points à reprendre avec l'enseignant :** Les erreurs restantes de PHPStan, la différence entre les rôles « gestionnaire » et « manager », et l'envoi réel des e-mails.
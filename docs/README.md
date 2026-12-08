# PapeterieL

Application web de gestion pour une papeterie : clients, produits et commandes.
Projet en binôme, réalisé avec FlightPHP, Twig et SQLite.

## Prérequis

- PHP 8.2 ou plus, avec l'extension `pdo_sqlite`
- Composer
- SQLite (commande `sqlite3`)

## Installation

```bash
git clone https://github.com/KrtLcs07/papeterieL.git
cd papeterieL
composer install
```

Copier le fichier de configuration (s'il n'existe pas déjà) :

```bash
copy app\config\config_sample.php app\config\config.php
```

## Créer la base de données

La base `database.sqlite` n'est pas dans Git : elle se crée avec les scripts du dossier `migrations/`.

```bash
sqlite3 database.sqlite ".read migrations/schema.sql"
sqlite3 database.sqlite ".read migrations/seeds.sql"
```

- `schema.sql` crée les tables.
- `seeds.sql` ajoute les données de démonstration.

Pour repartir de zéro, supprimer `database.sqlite` puis relancer les deux commandes.

## Lancer le projet

```bash
composer start
```

Ouvrir ensuite http://localhost:8000/clients

## Vérifications

```bash
composer check
```

## Structure

| Dossier | Contenu |
|---|---|
| `app/Controller/` | Contrôleurs (clients, authentification) |
| `app/Model/` | Modèles de données |
| `app/views/` | Pages Twig |
| `app/config/routes.php` | Les adresses de l'application |
| `migrations/` | Scripts SQL (schéma et données de démonstration) |
| `docs/maquettes.md` | Maquettes de l'interface |
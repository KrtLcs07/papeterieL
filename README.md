# Papeterie L

Application web de gestion pour une papeterie : clients, produits, commandes et tableau de bord.
Projet en binôme, réalisé avec FlightPHP, Twig et SQLite.

## Prérequis

- PHP 8.2 ou plus, avec l'extension `pdo_sqlite`
- Composer

## Installation

```bat
git clone https://github.com/KrtLcs07/papeterieL.git
cd papeterieL
composer install
copy app\config\config_sample.php app\config\config.php
```

## Créer la base de données

```bat
php -r "$p=new PDO('sqlite:database.sqlite'); $p->exec(file_get_contents('migrations/schema.sql')); $p->exec(file_get_contents('migrations/seeds.sql'));"
```

Pour repartir de zéro, supprimer `database.sqlite` puis relancer la commande.

## Lancement

```bat
composer start
```

Ouvrir ensuite http://localhost:8000

## Comptes de démonstration

Mot de passe de tous les comptes : `Demo1234!`

| E-mail | Rôle |
|---|---|
| admin@papeterie.test | administrateur |
| gestionnaire@papeterie.test | gestionnaire (produits, tableau de bord) |
| manager@papeterie.test | manager (liste et statut des commandes) |
| employe@papeterie.test | utilisateur (saisie de commandes) |

## Tests

```bat
composer test
```

## Documents

- [Maquettes](docs/maquettes.md)
- [Charte graphique](charte.md)
- [Modèle de données](dessin_modele.md)
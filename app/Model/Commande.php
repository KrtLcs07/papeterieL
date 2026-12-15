<?php

declare(strict_types=1);

namespace App\Model;

use Flight;
use flight\ActiveRecord;
use PDO;

/**
 * @property int         $id
 * @property int|null    $id_client
 * @property int         $id_utilisateur
 * @property string      $date_commande
 * @property string      $statut
 * @property float       $total
 * @property string|null $date_suppression
 */
class Commande extends ActiveRecord
{
    public function __construct(mixed $databaseConnection)
    {
        parent::__construct($databaseConnection, 'commandes');
    }

    public static function valider(array $data): array
{
    $erreurs = [];
    if (empty($data['client']))                       $erreurs['client']  = 'obligatoire';
    if (!isset($data['montant']) || $data['montant'] < 0) $erreurs['montant'] = 'entier positif attendu';
    if (empty($data['statut']))                       $erreurs['statut']  = 'obligatoire';
    if (in_array($data['statut'], ['brouillon', 'validee', 'livree', 'annulee'], true) === false) {
        $erreurs['statut'] = 'valeur invalide';
    }
    if (empty($data['date_commande']))                $erreurs['date_commande'] = 'obligatoire';
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['date_commande'])) {
        $erreurs['date_commande'] = 'format invalide, attendu AAAA-MM-JJ';
    }
    return $erreurs;
}

    public static function lister(): array
    {
        $pdo = Flight::db();
        return $pdo->query('SELECT * FROM commandes ORDER BY id')
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        $pdo = Flight::db();
        $stmt = $pdo->prepare('SELECT * FROM commandes WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $commande = $stmt->fetch(PDO::FETCH_ASSOC);
        return $commande ?: null;
    }

    public static function creer(array $data): int
    {
        $pdo = Flight::db();
        $stmt = $pdo->prepare('INSERT INTO commandes (id_client, id_utilisateur, date_commande, statut, total) VALUES (:id_client, :id_utilisateur, :date_commande, :statut, :total)');
        $stmt->execute([
            'id_client' => $data['id_client'] ?? null,
            'id_utilisateur' => $data['id_utilisateur'],
            'date_commande' => $data['date_commande'],
            'statut' => $data['statut'],
            'total' => $data['total'],
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function modifier(int $id, array $data): bool
    {
        $pdo = Flight::db();
        $stmt = $pdo->prepare('UPDATE commandes SET id_client = :id_client, id_utilisateur = :id_utilisateur, date_commande = :date_commande, statut = :statut, total = :total WHERE id = :id');
        $stmt->execute([
            'id_client' => $data['id_client'] ?? null,
            'id_utilisateur' => $data['id_utilisateur'],
            'date_commande' => $data['date_commande'],
            'statut' => $data['statut'],
            'total' => $data['total'],
            'id' => $id,
        ]);
        return $stmt->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $pdo = Flight::db();
        $stmt = $pdo->prepare('DELETE FROM commandes WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public static function supprimerNonDefinitivement(int $id): bool
    {
        $pdo = Flight::db();
        $stmt = $pdo->prepare('UPDATE commandes SET date_suppression = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }
}

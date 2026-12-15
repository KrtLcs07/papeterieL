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
        $clientId = $data['id_client'] ?? null;
        if (
            $clientId !== null
            && (!is_scalar($clientId) || filter_var($clientId, FILTER_VALIDATE_INT) === false || (int) $clientId < 1)
        ) {
            $erreurs['id_client'] = 'identifiant invalide';
        }

        $total = $data['total'] ?? null;
        if (!is_numeric($total) || !is_finite((float) $total) || (float) $total < 0) {
            $erreurs['montant'] = 'nombre positif ou nul attendu';
        }

        $statut = $data['statut'] ?? null;
        $statutsAutorises = ['brouillon', 'validee', 'livree', 'annulee'];
        if (!is_string($statut) || !in_array($statut, $statutsAutorises, true)) {
            $erreurs['statut'] = $statut === null || $statut === ''
                ? 'obligatoire'
                : 'valeur invalide';
        }

        $dateCommande = $data['date_commande'] ?? null;
        if (!is_string($dateCommande) || $dateCommande === '') {
            $erreurs['date_commande'] = 'obligatoire';
        } elseif (
            preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $dateCommande, $parts) !== 1
            || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])
        ) {
            $erreurs['date_commande'] = 'format invalide, attendu AAAA-MM-JJ';
        }

        return $erreurs;
    }

    public static function lister(?string $statut = null, ?int $limite = null, int $decalage = 0): array
    {
        if ($limite !== null && $limite < 0) {
            throw new \InvalidArgumentException('La limite ne peut pas être négative.');
        }
        if ($decalage < 0) {
            throw new \InvalidArgumentException('Le décalage ne peut pas être négatif.');
        }

        $pdo = Flight::db();
        $sql = 'SELECT * FROM commandes';
        if ($statut !== null) {
            $sql .= ' WHERE statut = :statut';
        }
        $sql .= ' ORDER BY id';
        if ($limite !== null) {
            $sql .= ' LIMIT :limite OFFSET :decalage';
        }

        $stmt = $pdo->prepare($sql);
        if ($statut !== null) {
            $stmt->bindValue(':statut', $statut, PDO::PARAM_STR);
        }
        if ($limite !== null) {
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->bindValue(':decalage', $decalage, PDO::PARAM_INT);
        }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function compter(?string $statut = null): int
    {
        $pdo = Flight::db();
        $sql = 'SELECT COUNT(*) FROM commandes';
        if ($statut !== null) {
            $sql .= ' WHERE statut = :statut';
        }

        $stmt = $pdo->prepare($sql);
        if ($statut !== null) {
            $stmt->bindValue(':statut', $statut, PDO::PARAM_STR);
        }
        $stmt->execute();

        return (int) $stmt->fetchColumn();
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

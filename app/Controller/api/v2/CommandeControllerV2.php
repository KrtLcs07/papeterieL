<?php

declare(strict_types=1);

namespace App\Controller\api\v2;

use App\api\v2\CommandePresenterV2;
use App\Model\Commande;
use Flight;

class CommandeControllerV2
{
    public static function lister(): void
    {
        $query = Flight::request()->query;
        $page = self::entierPositif($query->page ?? '1');
        $limite = self::entierPositif($query->limite ?? '10');
        $statutSaisi = $query->statut ?? null;

        $erreurs = [];
        if ($page === null) {
            $erreurs['page'] = 'doit être un entier supérieur à zéro';
        }
        if ($limite === null) {
            $erreurs['limite'] = 'doit être un entier supérieur à zéro';
        }
        if ($statutSaisi !== null && $statutSaisi !== '' && !is_string($statutSaisi)) {
            $erreurs['statut'] = 'doit être une chaîne de caractères';
        }
        if ($erreurs !== []) {
            self::erreur('VALIDATION', 'Les paramètres de recherche sont invalides.', $erreurs, 400);
            return;
        }

        $page = (int) $page;
        $limite = (int) $limite;
        if ($page - 1 > intdiv(PHP_INT_MAX, $limite)) {
            self::erreur(
                'VALIDATION',
                'Les paramètres de recherche sont invalides.',
                ['page' => 'valeur trop élevée'],
                400
            );
            return;
        }

        $statut = is_string($statutSaisi) && $statutSaisi !== '' ? $statutSaisi : null;
        $total = Commande::compter($statut);
        $commandes = Commande::lister($statut, $limite, ($page - 1) * $limite);
        $data = array_map(
            [CommandePresenterV2::class, 'presenter'],
            $commandes
        );

        Flight::json([
            'data' => $data,
            'meta' => [
                'page' => $page,
                'limite' => $limite,
                'total' => $total,
                'pages' => (int) ceil($total / $limite),
            ],
        ]);
    }

    public static function lire(string $id): void
    {
        $commande = Commande::trouver((int) $id);
        if ($commande === null) {
            self::erreur('NOT_FOUND', 'Commande introuvable.', [], 404);
            return;
        }

        Flight::json([
            'data' => CommandePresenterV2::presenter($commande),
        ]);
    }

    public static function creer(): void
    {
        $data = self::lireCorps();
        if ($data === null) {
            self::erreur('BAD_REQUEST', 'Le corps JSON est invalide.', ['corps' => 'JSON invalide'], 400);
            return;
        }

        $data = self::normaliserDonnees($data);
        $erreurs = self::validerDonnees($data);
        if ($erreurs !== []) {
            self::erreur('VALIDATION', 'Les données de la commande sont invalides.', $erreurs, 400);
            return;
        }

        $id = Commande::creer($data);
        Flight::response()->header('Location', '/api/v2/commandes/' . $id);
        Flight::json(['data' => ['id' => $id]], 201);
    }

    public static function modifier(string $id): void
    {
        if (Commande::trouver((int) $id) === null) {
            self::erreur('NOT_FOUND', 'Commande introuvable.', [], 404);
            return;
        }

        $data = self::lireCorps();
        if ($data === null) {
            self::erreur('BAD_REQUEST', 'Le corps JSON est invalide.', ['corps' => 'JSON invalide'], 400);
            return;
        }

        $data = self::normaliserDonnees($data);
        $erreurs = self::validerDonnees($data);
        if ($erreurs !== []) {
            self::erreur('VALIDATION', 'Les données de la commande sont invalides.', $erreurs, 400);
            return;
        }

        Commande::modifier((int) $id, $data);
        Flight::json(['data' => ['message' => 'Commande modifiée']]);
    }

    public static function supprimer(string $id): void
    {
        if (Commande::trouver((int) $id) === null) {
            self::erreur('NOT_FOUND', 'Commande introuvable.', [], 404);
            return;
        }

        Commande::supprimer((int) $id);
        Flight::halt(204);
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function lireCorps(): ?array
    {
        $data = json_decode(Flight::request()->getBody(), true);
        return is_array($data) ? $data : null;
    }

    /**
     * Accept V2 field names and normalize them to the database/model fields.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private static function normaliserDonnees(array $data): array
    {
        if (!array_key_exists('id_client', $data) && array_key_exists('client', $data)) {
            $data['id_client'] = $data['client'];
        }

        if (array_key_exists('montant', $data)) {
            $montant = $data['montant'];
            if (is_array($montant)) {
                $data['total'] = ($montant['devise'] ?? null) === 'MGA'
                    ? ($montant['valeur'] ?? null)
                    : null;
            } else {
                $data['total'] = $montant;
            }
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, string>
     */
    private static function validerDonnees(array $data): array
    {
        $erreurs = Commande::valider($data);
        $utilisateurId = $data['id_utilisateur'] ?? null;
        if (
            !is_scalar($utilisateurId)
            || filter_var($utilisateurId, FILTER_VALIDATE_INT) === false
            || (int) $utilisateurId < 1
        ) {
            $erreurs['id_utilisateur'] = 'identifiant obligatoire et valide';
        }

        if (array_key_exists('id_client', $erreurs)) {
            $erreurs['client'] = $erreurs['id_client'];
            unset($erreurs['id_client']);
        }

        return $erreurs;
    }

    private static function entierPositif($value): ?int
    {
        if (!is_scalar($value) || filter_var($value, FILTER_VALIDATE_INT) === false) {
            return null;
        }

        $integer = (int) $value;
        return $integer > 0 ? $integer : null;
    }

    /**
     * @param array<string, string> $champs
     */
    private static function erreur(string $code, string $message, array $champs, int $status): void
    {
        Flight::json([
            'erreur' => [
                'code' => $code,
                'message' => $message,
                'champs' => $champs,
            ],
        ], $status);
    }
}

<?php

declare(strict_types=1);

namespace App\Controller\api\v1;

use App\api\v1\CommandePresenterV1;
use App\Model\Commande;
use Flight;
use App\api\Reponse;

class CommandeControllerV1
{
    public static function lister(): void
    {
        $liste = array_map(
            [CommandePresenterV1::class, 'presenter'],
            Commande::lister()
        );
        Flight::json($liste);
    }

    public static function lire(string $id): void
    {
        $commande = Commande::trouver((int) $id);
        if ($commande === null) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }
        Reponse::ok(CommandePresenterV1::presenter($commande));
    }
    public static function creer(): void
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Flight::halt(400, json_encode(['message' => 'Corps invalide']));
        }
        $erreurs = Commande::valider($data);

        if ($erreurs !== []) {
            $champ = array_key_first($erreurs);
            Reponse::erreur($champ . ' : ' . $erreurs[$champ], 400);
            return;
        }
        $id = Commande::creer($data);
        Flight::response()->header('Location', "/api/v1/commandes/$id");
        Flight::json(['id' => $id], 201);
        Flight::response()->header('Location', "/api/v1/commandes/$id");
    }

    public static function modifier(string $id): void
    {
        $commande = Commande::trouver((int) $id);
        if ($commande === null) {
            Flight::halt(404, json_encode(['message' => 'Commande non trouvée']));
        }
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Flight::halt(400, json_encode(['message' => 'Corps invalide']));
        }
        $erreurs = Commande::valider($data);

        if ($erreurs !== []) {
            $champ = array_key_first($erreurs);
            Reponse::erreur($champ . ' : ' . $erreurs[$champ], 400);
            return;
        }
        Commande::modifier((int) $id, $data);
        Flight::json(['message' => 'Commande modifiée']);
    }

    public static function supprimer(string $id): void
    {
        $commande = Commande::trouver((int) $id);
        if ($commande === null) {
            Flight::halt(404, json_encode(['message' => 'Commande non trouvée']));
        }
        Commande::supprimer((int) $id);
        Flight::halt(204);
    }
}

<?php

declare(strict_types=1);

namespace App\Controller\api\v1;

use App\Model\Commande;
use Flight;

class CommandeControllerV1
{
    public static function lister(): void
    {
        $liste = Commande::lister();
        Flight::json($liste);
    }

    public static function lire(int $id): void
    {
        $commande = Commande::trouver($id);
        if ($commande === null) {
            Flight::halt(404, json_encode(['message' => 'Commande non trouvée']));
        }
        Flight::json($commande);
    }
}
<?php

declare(strict_types=1);

namespace App\Controller\api\v1;

use App\Model\Commande;
use Flight;
use App\api\Reponse;

class CommandeControllerV1
{
    public static function lister(): void
    {
        $liste = Commande::lister();
        Flight::json($liste);
    }

    public static function lire(string $id): void
    {
        $commande = Commande::trouver((int) $id);
        if ($commande === null) {
            Reponse::erreur('Commande introuvable', 404);
            return;
        }
        Reponse::ok($commande);
    }
}
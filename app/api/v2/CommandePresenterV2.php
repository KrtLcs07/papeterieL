<?php

declare(strict_types=1);

namespace App\api\v2;

class CommandePresenterV2
{
    public static function presenter(array $c): array
    {
        return [
            'id'            => (int) $c['id'],
            'client'        => isset($c['id_client']) ? (int) $c['id_client'] : null,
            'montant'       => ['valeur' => (float) $c['total'], 'devise' => 'MGA'],
            'statut'        => $c['statut'],
            'date_commande' => $c['date_commande'],
        ];
    }
}
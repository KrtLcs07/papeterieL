<?php

declare(strict_types=1);

namespace App\Model;

use flight\ActiveRecord;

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
}

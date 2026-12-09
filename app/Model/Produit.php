<?php

declare(strict_types=1);

namespace App\Model;

use flight\ActiveRecord;

/**
 * @property int         $id
 * @property string      $nom
 * @property string|null $description
 * @property float       $prix
 * @property int         $stock
 * @property int         $id_categorie
 * @property string|null $date_suppression
 */
class Produit extends ActiveRecord
{
    public function __construct(mixed $databaseConnection)
    {
        parent::__construct($databaseConnection, 'produits');
    }
}

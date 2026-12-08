<?php

declare(strict_types=1);

namespace App\Model;

use flight\ActiveRecord;

/**
 * @property int         $id
 * @property string      $nom
 * @property string|null $description
 * @property float|null   $prix
 * @property int|null    $stock
 * @property int|null $id_categorie
 * @property string|null $date_suppression
 */
class Produit extends ActiveRecord
{
    public function __construct($databaseConnection)
    {
        parent::__construct($databaseConnection, 'produits');
    }
}
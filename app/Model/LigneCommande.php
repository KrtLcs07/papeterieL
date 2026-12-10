<?php

declare(strict_types=1);

namespace App\Model;

use flight\ActiveRecord;

/**
 * @property int   $id
 * @property int   $id_commande
 * @property int   $id_produit
 * @property int   $quantite
 * @property float $prix_unitaire
 */
class LigneCommande extends ActiveRecord
{
    public function __construct(mixed $databaseConnection)
    {
        parent::__construct($databaseConnection, 'lignes_commande');
    }
}

<?php

declare(strict_types=1);

namespace App\Model;
use flight\ActiveRecord;

/**
 * @property int         $id
 * @property string      $nom
 * @property string|null $prenom
 * @property string|null $email
 * @property string|null $mot_de_passe
 * @property string      $role
 */
class Utilisateur extends ActiveRecord
{


    public function __construct(mixed $databaseConnection)
    {
        parent::__construct($databaseConnection, 'utilisateurs');
    }

}

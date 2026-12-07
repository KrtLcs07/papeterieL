<?php

declare(strict_types=1);

namespace App\Utils;

class ValidationClient
{
    /**
     * @param array<string,string> $d
     * @return array<string,string>
     */
    public static function valider(array $d): array
    {
        $erreurs = [];
        if ($d['nom'] === '') {
            $erreurs['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($d['nom']) > 100) {
            $erreurs['nom'] = 'Le nom est trop long (100 caractères maximum).';
        }
        if ($d['email'] !== '' && filter_var($d['email'], FILTER_VALIDATE_EMAIL) === false) {
            $erreurs['email'] = "L'adresse e-mail n'est pas valide.";
        }
        return $erreurs;
    }
}
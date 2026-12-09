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
        if (mb_strlen($d['prenom']) > 100) {
    $erreurs['prenom'] = 'Le prénom est trop long (100 caractères maximum).';
    }
    if (mb_strlen($d['email']) > 150) {
    $erreurs['email'] = "L'adresse e-mail est trop longue (150 caractères maximum).";
    }
    if ($d['telephone'] !== '' && preg_match('/^[0-9 +().-]{6,20}$/', $d['telephone']) !== 1) {
    $erreurs['telephone'] = 'Le téléphone n\'est pas valide (6 à 20 caractères : chiffres, espaces, +, -, . ou parenthèses).';
    }
    if (mb_strlen($d['adresse']) > 255) {
    $erreurs['adresse'] = "L'adresse est trop longue (255 caractères maximum).";
    }
        return $erreurs;
    }
}
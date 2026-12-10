<?php

declare(strict_types=1);

namespace App\Utils;

class ValidationProfil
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

        if ($d['prenom'] === '') {
            $erreurs['prenom'] = 'Le prénom est obligatoire.';
        } elseif (mb_strlen($d['prenom']) > 100) {
            $erreurs['prenom'] = 'Le prénom est trop long (100 caractères maximum).';
        }

        if ($d['email'] === '') {
            $erreurs['email'] = "L'adresse e-mail est obligatoire.";
        } elseif (filter_var($d['email'], FILTER_VALIDATE_EMAIL) === false) {
            $erreurs['email'] = "L'adresse e-mail n'est pas valide.";
        } elseif (mb_strlen($d['email']) > 150) {
            $erreurs['email'] = "L'adresse e-mail est trop longue (150 caractères maximum).";
        }

        return $erreurs;
    }

    /**
     * @param array<string,string> $d clés : ancien, nouveau, confirmation
     * @return array<string,string>
     */
    public static function validerMotDePasse(array $d, string $hashActuel): array
    {
        $erreurs = [];

        if ($d['ancien'] === '') {
            $erreurs['ancien'] = 'Saisissez votre mot de passe actuel.';
        } elseif (!password_verify($d['ancien'], $hashActuel)) {
            $erreurs['ancien'] = 'Le mot de passe actuel est incorrect.';
        }

        if (strlen($d['nouveau']) < 8) {
            $erreurs['nouveau'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        } elseif (strlen($d['nouveau']) > 72) {
            $erreurs['nouveau'] = 'Le nouveau mot de passe est trop long (72 caractères maximum).';
        } elseif ($d['nouveau'] === $d['ancien']) {
            $erreurs['nouveau'] = "Le nouveau mot de passe doit être différent de l'ancien.";
        }

        if ($d['confirmation'] !== $d['nouveau']) {
            $erreurs['confirmation'] = 'La confirmation ne correspond pas au nouveau mot de passe.';
        }

        return $erreurs;
    }
}

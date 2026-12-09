<?php

declare(strict_types=1);

namespace App\Utils;

class ValidationProduit
{
    /**
     * @param array<string,string> $d
     * @param array<int,int> $idsCategories
     * @return array<string,string>
     */
    public static function valider(array $d, array $idsCategories): array
    {
        $erreurs = [];

        if ($d['nom'] === '') {
            $erreurs['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($d['nom']) > 100) {
            $erreurs['nom'] = 'Le nom est trop long (100 caractères maximum).';
        }

        if (!is_numeric($d['prix']) || (float) $d['prix'] < 0) {
            $erreurs['prix'] = 'Le prix doit être un nombre positif ou nul.';
        }

        $stock = filter_var($d['stock'], FILTER_VALIDATE_INT);
        if ($stock === false || $stock < 0) {
            $erreurs['stock'] = 'Le stock doit être un entier positif ou nul.';
        }

        if (!in_array((int) $d['id_categorie'], $idsCategories, true)) {
            $erreurs['id_categorie'] = 'Choisissez une catégorie valide.';
        }
        if (mb_strlen($d['description']) > 500) {
        $erreurs['description'] = 'La description est trop longue (500 caractères maximum).';
        }
        return $erreurs;
    }
}
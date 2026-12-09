<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Utils\ValidationProduit;
use PHPUnit\Framework\TestCase;

class ValidationProduitTest extends TestCase
{
    /**
     * @param array<string,string> $surcharge
     * @return array<string,string>
     */
    private function donnees(array $surcharge = []): array

    {
        return array_merge([
            'nom' => 'Stylo',
            'description' => 'Stylo bleu',
            'prix' => '1500',
            'stock' => '10',
            'id_categorie' => '1',
        ], $surcharge);
    }

    public function testDonneesValidesSansErreur(): void
    {
        $this->assertSame([], ValidationProduit::valider($this->donnees(), [1, 2]));
    }

    public function testNomObligatoire(): void
    {
        $e = ValidationProduit::valider($this->donnees(['nom' => '']), [1]);
        $this->assertArrayHasKey('nom', $e);
    }

    public function testPrixNegatifOuTexte(): void
    {
        $this->assertArrayHasKey('prix', ValidationProduit::valider($this->donnees(['prix' => '-5']), [1]));
        $this->assertArrayHasKey('prix', ValidationProduit::valider($this->donnees(['prix' => 'abc']), [1]));
    }

    public function testStockInvalide(): void
    {
        $this->assertArrayHasKey('stock', ValidationProduit::valider($this->donnees(['stock' => '-1']), [1]));
        $this->assertArrayHasKey('stock', ValidationProduit::valider($this->donnees(['stock' => '2.5']), [1]));
    }

    public function testCategorieInexistante(): void
    {
        $e = ValidationProduit::valider($this->donnees(['id_categorie' => '99']), [1, 2]);
        $this->assertArrayHasKey('id_categorie', $e);
    }

    public function testDescriptionTropLongue(): void
    {
        $e = ValidationProduit::valider($this->donnees(['description' => str_repeat('a', 501)]), [1]);
        $this->assertArrayHasKey('description', $e);
    }
}
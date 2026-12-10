<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Utils\ValidationClient;
use PHPUnit\Framework\TestCase;

class ValidationClientTest extends TestCase
{
    /**
     * @param array<string,string> $surcharge
     * @return array<string,string>
     */
    private function donnees(array $surcharge = []): array
    {
        return array_merge([
            'nom' => 'Rakoto',
            'prenom' => 'Jean',
            'email' => 'jean@mail.com',
            'telephone' => '034 12 345 67',
            'adresse' => 'Antananarivo',
        ], $surcharge);
    }

    public function testDonneesValidesSansErreur(): void
    {
        $this->assertSame([], ValidationClient::valider($this->donnees()));
    }

    public function testNomObligatoire(): void
    {
        $e = ValidationClient::valider($this->donnees(['nom' => '']));
        $this->assertArrayHasKey('nom', $e);
    }

    public function testNomTropLong(): void
    {
        $e = ValidationClient::valider($this->donnees(['nom' => str_repeat('a', 101)]));
        $this->assertArrayHasKey('nom', $e);
    }

    public function testEmailInvalide(): void
    {
        $e = ValidationClient::valider($this->donnees(['email' => 'pas-un-email']));
        $this->assertArrayHasKey('email', $e);
    }

    public function testEmailVideAccepte(): void
    {
        $e = ValidationClient::valider($this->donnees(['email' => '']));
        $this->assertArrayNotHasKey('email', $e);
    }

    public function testTelephoneInvalide(): void
    {
        $e = ValidationClient::valider($this->donnees(['telephone' => 'abc']));
        $this->assertArrayHasKey('telephone', $e);
    }

    public function testPrenomEtAdresseTropLongs(): void
    {
        $e = ValidationClient::valider($this->donnees([
            'prenom' => str_repeat('a', 101),
            'adresse' => str_repeat('a', 256),
        ]));
        $this->assertArrayHasKey('prenom', $e);
        $this->assertArrayHasKey('adresse', $e);
    }
}
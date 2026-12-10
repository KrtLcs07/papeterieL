<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controller\CommandeController;
use flight\database\SimplePdo;
use flight\Engine;
use PHPUnit\Framework\TestCase;

class CommandeValidationTest extends TestCase
{
    public function testInvalidQuantityIsReportedBesideFieldAndInputIsPreserved(): void
    {
        $previousSession = $_SESSION ?? null;
        $db = new SimplePdo('sqlite::memory:');
        $db->runQuery(
            'CREATE TABLE clients (
                id INTEGER PRIMARY KEY,
                nom TEXT NOT NULL,
                prenom TEXT,
                email TEXT,
                telephone TEXT,
                adresse TEXT,
                date_suppression TEXT
            )'
        );
        $db->runQuery(
            'CREATE TABLE produits (
                id INTEGER PRIMARY KEY,
                nom TEXT NOT NULL,
                description TEXT,
                prix REAL NOT NULL,
                stock INTEGER NOT NULL,
                id_categorie INTEGER NOT NULL,
                date_suppression TEXT
            )'
        );
        $db->runQuery(
            'INSERT INTO produits (id, nom, prix, stock, id_categorie)
             VALUES (?, ?, ?, ?, ?)',
            [3, 'Cahier', 2.5, 10, 1]
        );

        $_SESSION = [
            'user' => ['id' => 7, 'role' => 'utilisateur'],
            'commande_csrf_token' => 'valid-token',
        ];

        /** @var array<string, mixed> $rendered */
        $rendered = [];
        $response = new class {
            public ?int $statusCode = null;

            public function status(int $statusCode): void
            {
                $this->statusCode = $statusCode;
            }
        };
        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['request', 'render', 'response'])
            ->getMock();
        $app->method('request')->willReturn((object) [
            'data' => (object) [
                'csrf_token' => 'valid-token',
                'id_client' => '',
                'lignes' => [
                    ['id_produit' => '3', 'quantite' => '0'],
                ],
            ],
        ]);
        $app->method('response')->willReturn($response);
        $app->expects($this->once())
            ->method('render')
            ->with(
                'commandes/creer',
                $this->callback(static function (array $data) use (&$rendered): bool {
                    $rendered = $data;
                    return true;
                })
            );

        try {
            (new CommandeController($app, $db))->enregistrer();
        } finally {
            if ($previousSession === null) {
                unset($_SESSION);
            } else {
                $_SESSION = $previousSession;
            }
        }

        $this->assertSame(422, $response->statusCode);
        $lines = $rendered['lignes'] ?? null;
        $this->assertIsArray($lines);
        $firstLine = $lines[0] ?? null;
        $this->assertIsArray($firstLine);
        $this->assertSame('3', $firstLine['id_produit'] ?? null);
        $this->assertSame('0', $firstLine['quantite'] ?? null);
        $errors = $rendered['erreurs'] ?? null;
        $this->assertIsArray($errors);
        $this->assertSame(
            'Saisissez une quantité entière supérieure à zéro.',
            $errors['quantite_0'] ?? null
        );
    }
}

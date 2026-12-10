<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controller\CommandeController;
use flight\database\SimplePdo;
use flight\Engine;
use PHPUnit\Framework\TestCase;

class CommandeControllerTest extends TestCase
{
    public function testManagerCreatingOrderIsSentToDecisionPage(): void
    {
        $db = $this->createDatabase();
        $db->runQuery('INSERT INTO categories (nom) VALUES (?)', ['Papeterie']);
        $db->runQuery(
            'INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)',
            ['Manager', 'Mina', 'manager@example.com', 'hash', 'manager']
        );
        $db->runQuery(
            'INSERT INTO produits (nom, prix, stock, id_categorie) VALUES (?, ?, ?, ?)',
            ['Cahier', 2.5, 10, 1]
        );

        $this->withSession([
            'user' => ['id' => 1, 'role' => 'manager'],
            'commande_csrf_token' => 'csrf-test-token',
        ], function () use ($db): void {
            $app = $this->getMockBuilder(Engine::class)
                ->disableOriginalConstructor()
                ->addMethods(['request', 'redirect'])
                ->getMock();
            $app->expects($this->once())
                ->method('request')
                ->willReturn((object) [
                    'data' => (object) [
                        'csrf_token' => 'csrf-test-token',
                        'id_client' => '',
                        'lignes' => [['id_produit' => '1', 'quantite' => '2']],
                    ],
                ]);
            $app->expects($this->once())
                ->method('redirect')
                ->with('/commandes/1?succes=cree');

            (new CommandeController($app, $db))->enregistrer();
        });

        $this->assertSame('brouillon', $db->fetchField('SELECT statut FROM commandes WHERE id = 1'));
    }

    public function testManagerCanChangeOrderStatus(): void
    {
        $db = $this->createDatabase();
        $db->runQuery(
            'INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)',
            ['Manager', 'Mina', 'manager@example.com', 'hash', 'manager']
        );
        $db->runQuery(
            'INSERT INTO commandes (id_client, id_utilisateur) VALUES (?, ?)',
            [null, 1]
        );

        $this->withSession(['commande_csrf_token' => 'csrf-test-token'], function () use ($db): void {
            $app = $this->getMockBuilder(Engine::class)
                ->disableOriginalConstructor()
                ->addMethods(['request', 'redirect'])
                ->getMock();
            $app->expects($this->once())
                ->method('request')
                ->willReturn((object) [
                    'data' => (object) [
                        'csrf_token' => 'csrf-test-token',
                        'statut' => 'livree',
                    ],
                ]);
            $app->expects($this->once())
                ->method('redirect')
                ->with('/commandes/1?succes=statut');

            (new CommandeController($app, $db))->changerStatut('1');
        });

        $this->assertSame('livree', $db->fetchField('SELECT statut FROM commandes WHERE id = 1'));
    }

    public function testUserCreatingOrderIsSentToOwnDecisionPage(): void
    {
        $db = $this->createDatabase();
        $db->runQuery('INSERT INTO categories (nom) VALUES (?)', ['Papeterie']);
        $db->runQuery(
            'INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)',
            ['Client', 'Camille', 'camille@example.com', 'hash', 'utilisateur']
        );
        $db->runQuery(
            'INSERT INTO produits (nom, prix, stock, id_categorie) VALUES (?, ?, ?, ?)',
            ['Stylo', 1.5, 10, 1]
        );

        $this->withSession([
            'user' => ['id' => 1, 'role' => 'utilisateur'],
            'commande_csrf_token' => 'csrf-test-token',
        ], function () use ($db): void {
            $app = $this->getMockBuilder(Engine::class)
                ->disableOriginalConstructor()
                ->addMethods(['request', 'redirect'])
                ->getMock();
            $app->expects($this->once())
                ->method('request')
                ->willReturn((object) [
                    'data' => (object) [
                        'csrf_token' => 'csrf-test-token',
                        'id_client' => '',
                        'lignes' => [['id_produit' => '1', 'quantite' => '1']],
                    ],
                ]);
            $app->expects($this->once())
                ->method('redirect')
                ->with('/commandes/1/confirmation?succes=cree');

            (new CommandeController($app, $db))->enregistrer();
        });
    }

    public function testUserCanChooseOnlyValidateOrCancelForOwnDraftOrder(): void
    {
        $db = $this->createDatabase();
        $db->runQuery(
            'INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)',
            ['Client', 'Camille', 'camille@example.com', 'hash', 'utilisateur']
        );
        $db->runQuery(
            'INSERT INTO commandes (id_client, id_utilisateur) VALUES (?, ?)',
            [null, 1]
        );

        $this->withSession([
            'user' => ['id' => 1, 'role' => 'utilisateur'],
            'commande_csrf_token' => 'csrf-test-token',
        ], function () use ($db): void {
            $app = $this->getMockBuilder(Engine::class)
                ->disableOriginalConstructor()
                ->addMethods(['request', 'redirect'])
                ->getMock();
            $app->expects($this->once())
                ->method('request')
                ->willReturn((object) [
                    'data' => (object) [
                        'csrf_token' => 'csrf-test-token',
                        'statut' => 'validee',
                    ],
                ]);
            $app->expects($this->once())
                ->method('redirect')
                ->with('/commandes/1/confirmation?succes=statut');

            (new CommandeController($app, $db))->deciderUtilisateur('1');
        });

        $this->assertSame('validee', $db->fetchField('SELECT statut FROM commandes WHERE id = 1'));
    }

    private function createDatabase(): SimplePdo
    {
        $db = new SimplePdo('sqlite::memory:');
        $schema = file_get_contents(dirname(__DIR__, 2) . '/migrations/schema.sql');
        $this->assertNotFalse($schema);
        $db->exec($schema);

        return $db;
    }

    /**
     * @param array<string, mixed> $session
     */
    private function withSession(array $session, callable $callback): void
    {
        $previousSession = $_SESSION ?? null;
        $_SESSION = $session;

        try {
            $callback();
        } finally {
            if ($previousSession === null) {
                unset($_SESSION);
            } else {
                $_SESSION = $previousSession;
            }
        }
    }
}

<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controller\AdminController;
use flight\database\SimplePdo;
use flight\Engine;
use PHPUnit\Framework\TestCase;

class AdminControllerTest extends TestCase
{
    private SimplePdo $db;

    protected function setUp(): void
    {
        $this->db = new SimplePdo('sqlite::memory:');
        $this->db->runQuery('CREATE TABLE utilisateurs (id INTEGER PRIMARY KEY, role TEXT NOT NULL)');
        $this->db->runQuery('CREATE TABLE audit_log (id INTEGER PRIMARY KEY, utilisateur_id INTEGER, action TEXT, details TEXT, cree_le TEXT)');
        $this->db->runQuery("INSERT INTO utilisateurs (id, role) VALUES (1, 'administrateur'), (2, 'utilisateur')");

        $_SESSION = ['user' => ['id' => 1], 'logout_csrf_token' => 'jeton-test'];
    }

    protected function tearDown(): void
    {
        $_SESSION = [];
    }

    private function controller(string $jeton): AdminController
    {
        $request = (object) [
            'data' => (object) ['csrf_token' => $jeton, 'role' => 'manager'],
        ];

        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['request', 'redirect', 'halt'])
            ->getMock();
        $app->method('request')->willReturn($request);

        return new AdminController($app, $this->db);
    }

    private function role(): string
    {
        return (string) $this->db->fetchColumn('SELECT role FROM utilisateurs WHERE id = 2')[0];
    }

    private function lignesJournal(): int
    {
        return (int) $this->db->fetchColumn("SELECT COUNT(*) FROM audit_log WHERE action = 'changement_role'")[0];
    }

    public function testChangementDeRoleEstJournalise(): void
    {
        $this->controller('jeton-test')->changerRole('2');

        $this->assertSame('manager', $this->role());
        $this->assertSame(1, $this->lignesJournal());
    }

    public function testJetonInvalideNeChangeRien(): void
    {
        $this->controller('mauvais')->changerRole('2');

        $this->assertSame('utilisateur', $this->role());
        $this->assertSame(0, $this->lignesJournal());
    }
}

<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controller\ProfilController;
use flight\database\SimplePdo;
use flight\Engine;
use PHPUnit\Framework\TestCase;

class ProfilControllerTest extends TestCase
{
    private SimplePdo $db;

    protected function setUp(): void
    {
        $this->db = new SimplePdo('sqlite::memory:');
        $this->db->runQuery(
            "CREATE TABLE utilisateurs (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nom TEXT NOT NULL,
                prenom TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                mot_de_passe TEXT NOT NULL,
                role TEXT NOT NULL DEFAULT 'utilisateur'
            )"
        );
        $this->db->runQuery(
            'INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role) VALUES (?, ?, ?, ?, ?)',
            ['Alice', 'Martin', 'alice@example.com', password_hash('ancien123', PASSWORD_DEFAULT), 'utilisateur']
        );

        session_start();
        $_SESSION['user'] = [
            'id' => 1, 'nom' => 'Alice', 'prenom' => 'Martin',
            'email' => 'alice@example.com', 'role' => 'utilisateur',
        ];
    }

    /**
     * @param array<string,string> $post
     */
    private function controller(array $post): ProfilController
    {
        $request = (object) ['data' => (object) $post, 'query' => (object) []];

        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['request', 'render', 'redirect'])
            ->getMock();
        $app->method('request')->willReturn($request);

        return new ProfilController($app, $this->db);
    }

    private function colonne(string $nom): string
    {
        $valeurs = $this->db->fetchColumn('SELECT ' . $nom . ' FROM utilisateurs WHERE id = 1');
        return (string) $valeurs[0];
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function testProfilIgnoreUnChampRole(): void
    {
        $this->controller([
            'nom' => 'Alice',
            'prenom' => 'Durand',
            'email' => 'alice@example.com',
            'role' => 'admin',
        ])->enregistrer();

        $this->assertSame('utilisateur', $this->colonne('role'));
        $this->assertSame('Durand', $this->colonne('prenom'));
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function testChangementMotDePasseIgnoreUnChampRole(): void
    {
        $this->controller([
            'ancien' => 'ancien123',
            'nouveau' => 'nouveau456',
            'confirmation' => 'nouveau456',
            'role' => 'admin',
        ])->changerMotDePasse();

        $this->assertSame('utilisateur', $this->colonne('role'));
        $this->assertTrue(password_verify('nouveau456', $this->colonne('mot_de_passe')));
    }
}

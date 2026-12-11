<?php

declare(strict_types=1);

namespace App\Middleware;

use flight\database\SimplePdo;
use flight\Engine;

class EmailVerifieMiddleware
{
    /** @var Engine<object> */
    private $app;

    /** @var SimplePdo */
    private $db;

    /**
     * @param Engine<object> $app
     */
    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->db = $db;
    }

    /**
     * @param array<string, mixed> $params
     */
    public function before(array $params): void
    {
        $utilisateur = $this->db->fetchRow(
            'SELECT email_verifie_le FROM utilisateurs WHERE id = ?',
            [$_SESSION['user']['id'] ?? 0]
        );

        if (empty($utilisateur['email_verifie_le'])) {
            $this->app->redirect('/verification');
            exit;
        }
    }
}

<?php

declare(strict_types=1);

namespace App\Utils;

use flight\database\SimplePdo;

class Journal
{
    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    public function ajouter(string $action, string $details, ?int $utilisateurId = null): void
    {
        $this->db->runQuery(
            'INSERT INTO audit_log (utilisateur_id, action, details, cree_le) VALUES (?, ?, ?, ?)',
            [$utilisateurId, $action, $details, date('Y-m-d H:i:s')]
        );
    }
}

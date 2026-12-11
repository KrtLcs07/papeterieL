<?php

declare(strict_types=1);

namespace App\Utils;

use flight\database\SimplePdo;

class VerificationEmail
{
    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    public function envoyer(int $utilisateurId, string $email): void
    {
        $jeton = bin2hex(random_bytes(32));

        $this->db->runQuery(
            'INSERT INTO verifications_email (utilisateur_id, email, jeton_hash, expire_le, cree_le) VALUES (?, ?, ?, ?, ?)',
            [$utilisateurId, $email, hash('sha256', $jeton), date('Y-m-d H:i:s', time() + 86400), date('Y-m-d H:i:s')]
        );

        $lien = 'http://localhost:8000/verifier-email?jeton=' . $jeton;
        file_put_contents(
            dirname(__DIR__) . '/log/emails.log',
            date('Y-m-d H:i:s') . " | À : $email | Lien : $lien" . PHP_EOL,
            FILE_APPEND
        );
    }
}
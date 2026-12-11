<?php

declare(strict_types=1);

namespace App\Controller;

use flight\database\SimplePdo;
use flight\Engine;

class PreferencesController
{
    private Engine $app;
    private SimplePdo $db;

    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->db = $db;
    }

    public function afficher(): void
    {
        $this->app->render('preferences/formulaire', [
            'succes' => (string) ($this->app->request()->query->succes ?? ''),
        ]);
    }

    public function enregistrer(): void
    {
        $donnees = $this->app->request()->data;
        $jeton = $donnees->csrf_token ?? null;
        $attendu = $_SESSION['logout_csrf_token'] ?? null;
        if (!is_string($jeton) || !is_string($attendu) || !hash_equals($attendu, $jeton)) {
            $this->app->halt(403, 'Jeton de formulaire invalide.');
            return;
        }

        $langue = ($donnees->langue ?? 'fr') === 'en' ? 'en' : 'fr';

        $notifications = ($donnees->notifications ?? '') === '1' ? 1 : 0;

        $this->db->runQuery(
            'INSERT INTO preferences_utilisateur (utilisateur_id, langue, notifications) VALUES (?, ?, ?)
             ON CONFLICT(utilisateur_id) DO UPDATE SET langue = excluded.langue, notifications = excluded.notifications',
            [(int) ($_SESSION['user']['id'] ?? 0), $langue, $notifications]
        );
        $_SESSION['langue'] = $langue;
        $_SESSION['notifications'] = $notifications;

        $this->app->redirect('/preferences?succes=1');
    }
}

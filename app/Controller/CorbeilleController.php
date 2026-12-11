<?php

declare(strict_types=1);

namespace App\Controller;

use flight\database\SimplePdo;
use flight\Engine;

class CorbeilleController
{
    private Engine $app;
    private SimplePdo $db;

    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->db = $db;
    }

    public function index(): void
    {
        $this->app->render('corbeille/index', [
            'succes' => (string) ($this->app->request()->query->succes ?? ''),
            'clients' => $this->db->fetchAll(
                'SELECT id, nom, prenom, date_suppression FROM clients WHERE date_suppression IS NOT NULL ORDER BY date_suppression DESC'
            ),
            'produits' => $this->db->fetchAll(
                'SELECT id, nom, date_suppression FROM produits WHERE date_suppression IS NOT NULL ORDER BY date_suppression DESC'
            ),
        ]);
    }

    public function restaurer(string $type, string $id): void
    {
        $jeton = $this->app->request()->data->csrf_token ?? null;
        $attendu = $_SESSION['logout_csrf_token'] ?? null;
        if (!is_string($jeton) || !is_string($attendu) || !hash_equals($attendu, $jeton)) {
            $this->app->halt(403, 'Jeton de formulaire invalide.');
            return;
        }

        // Seules ces deux tables sont acceptées
        if (!in_array($type, ['clients', 'produits'], true)) {
            $this->app->halt(404, 'Élément introuvable');
            return;
        }

        $this->db->runQuery('UPDATE ' . $type . ' SET date_suppression = NULL WHERE id = ?', [(int) $id]);
        (new \App\Utils\Journal($this->db))->ajouter('restauration', $type . ' n°' . (int) $id, (int) ($_SESSION['user']['id'] ?? 0));
        $this->app->redirect('/corbeille?succes=restaure');
    }

    public function supprimer(string $type, string $id): void
    {
        $jeton = $this->app->request()->data->csrf_token ?? null;
        $attendu = $_SESSION['logout_csrf_token'] ?? null;
        if (!is_string($jeton) || !is_string($attendu) || !hash_equals($attendu, $jeton)) {
            $this->app->halt(403, 'Jeton de formulaire invalide.');
            return;
        }

        if (!in_array($type, ['clients', 'produits'], true)) {
            $this->app->halt(404, 'Élément introuvable');
            return;
        }

        // On refuse si l'élément apparaît dans une commande
        $requete = $type === 'clients'
            ? 'SELECT COUNT(*) AS n FROM commandes WHERE id_client = ?'
            : 'SELECT COUNT(*) AS n FROM lignes_commande WHERE id_produit = ?';
        $liees = $this->db->fetchRow($requete, [(int) $id]);
        if ((int) ($liees['n'] ?? 0) > 0) {
            $this->app->redirect('/corbeille?succes=lie');
            return;
        }

        // Seul un élément déjà dans la corbeille peut être effacé
        $this->db->runQuery('DELETE FROM ' . $type . ' WHERE id = ? AND date_suppression IS NOT NULL', [(int) $id]);
        (new \App\Utils\Journal($this->db))->ajouter('suppression_definitive', $type . ' n°' . (int) $id, (int) ($_SESSION['user']['id'] ?? 0));
        $this->app->redirect('/corbeille?succes=definitif');
    }
}

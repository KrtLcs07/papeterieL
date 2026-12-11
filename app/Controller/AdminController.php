<?php

declare(strict_types=1);

namespace App\Controller;

use App\Utils\Journal;
use flight\database\SimplePdo;
use flight\Engine;

class AdminController
{
    private const ROLES = ['utilisateur', 'gestionnaire', 'manager', 'administrateur'];

    private Engine $app;
    private SimplePdo $db;

    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->db = $db;
    }

    public function utilisateurs(): void
    {
        $this->app->render('admin/utilisateurs', [
            'utilisateurs' => $this->db->fetchAll('SELECT id, nom, prenom, email, role FROM utilisateurs ORDER BY nom'),
            'roles' => self::ROLES,
            'mon_id' => (int) ($_SESSION['user']['id'] ?? 0),
            'succes' => (string) ($this->app->request()->query->succes ?? ''),
        ]);
    }

    public function journal(): void
    {
        $query = $this->app->request()->query;
        $filtres = [
            'action' => trim((string) ($query->action ?? '')),
            'utilisateur' => trim((string) ($query->utilisateur ?? '')),
            'date' => trim((string) ($query->date ?? '')),
        ];

        $conditions = [];
        $params = [];
        if ($filtres['action'] !== '') {
            $conditions[] = 'a.action = ?';
            $params[] = $filtres['action'];
        }
        if ($filtres['utilisateur'] !== '') {
            $conditions[] = 'u.email LIKE ?';
            $params[] = '%' . $filtres['utilisateur'] . '%';
        }
        if ($filtres['date'] !== '') {
            $conditions[] = 'date(a.cree_le) = ?';
            $params[] = $filtres['date'];
        }

        $from = ' FROM audit_log a LEFT JOIN utilisateurs u ON u.id = a.utilisateur_id';
        if ($conditions !== []) {
            $from .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $total = (int) $this->db->fetchColumn('SELECT COUNT(*)' . $from, $params)[0];
        $pages = max(1, (int) ceil($total / 10));
        $page = min($pages, max(1, (int) ($query->page ?? 1)));

        $this->app->render('admin/journal', [
            'lignes' => $this->db->fetchAll(
                'SELECT a.cree_le, a.action, a.details, u.email' . $from
                . ' ORDER BY a.id DESC LIMIT 10 OFFSET ' . (($page - 1) * 10),
                $params
            ),
            'filtres' => $filtres,
            'page' => $page,
            'pages' => $pages,
        ]);
    }

    public function changerRole(string $id): void
    {
        $donnees = $this->app->request()->data;
        $jeton = $donnees->csrf_token ?? null;
        $attendu = $_SESSION['logout_csrf_token'] ?? null;

        if (!is_string($jeton) || !is_string($attendu) || !hash_equals($attendu, $jeton)) {
            $this->app->halt(403, 'Jeton de formulaire invalide.');
            return;
        }

        $role = $donnees->role ?? '';
        $monId = (int) ($_SESSION['user']['id'] ?? 0);

        // L'administrateur ne peut pas changer son propre rôle (il se bloquerait)
        if (!in_array($role, self::ROLES, true) || (int) $id === $monId) {
            $this->app->halt(403, 'Changement de rôle refusé.');
            return;
        }

        $utilisateur = $this->db->fetchRow('SELECT role FROM utilisateurs WHERE id = ?', [(int) $id]);
        if ($utilisateur === null) {
            $this->app->halt(404, 'Utilisateur introuvable');
            return;
        }

        if ($utilisateur['role'] !== $role) {
            $this->db->runQuery('UPDATE utilisateurs SET role = ? WHERE id = ?', [$role, (int) $id]);
            (new Journal($this->db))->ajouter(
                'changement_role',
                'Utilisateur n°' . (int) $id . ' : ' . $utilisateur['role'] . ' → ' . $role,
                $monId
            );
        }

        $this->app->redirect('/admin/utilisateurs?succes=role');
    }
}

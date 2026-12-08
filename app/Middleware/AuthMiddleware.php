<?php

namespace App\Middleware;

use flight\Engine;

class AuthMiddleware
{
    private Engine $app;

    /** @var string[] */
    private array $allowedRoles;

    /**
     * @param string[] $allowedRoles Rôles autorisés (vide = tout utilisateur connecté)
     */
    public function __construct(Engine $app, array $allowedRoles = [])
    {
        $this->app = $app;
        $this->allowedRoles = $allowedRoles;
    }

    /**
     * @param array<string, mixed> $params
     */
    public function before(array $params): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $user = $_SESSION['user'] ?? null;

        if (!$user) {
            $this->app->redirect('/login');
            exit;
        }

        if (!empty($this->allowedRoles)) {
            $role = $user['role'] ?? '';
            if (!in_array($role, $this->allowedRoles, true)) {
                $this->app->response()->status(403);
                $this->app->render('errors/403', [
                    'user' => $user,
                ]);
                exit;
            }
        }
    }
}
<?php

namespace App\Security;

use flight\Engine;

class AccessControl
{
    public static function currentUser(): ?array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        return $_SESSION['user'] ?? null;
    }

    public static function isAuthenticated(): bool
    {
        return self::currentUser() !== null;
    }

    /**
     * @param string[] $allowedRoles
     */
    public static function hasRole(array $allowedRoles): bool
    {
        $user = self::currentUser();
        if (!$user || empty($user['role'])) {
            return false;
        }

        return in_array($user['role'], $allowedRoles, true);
    }

    /**
     * @param string[] $allowedRoles
     */
    public static function enforce(Engine $app, array $allowedRoles): void
    {
        if (!self::isAuthenticated()) {
            $app->redirect('/login');
            exit;
        }

        if (!self::hasRole($allowedRoles)) {
            $app->response()->status(403);
            $app->render('errors/403', [
                'user' => self::currentUser(),
            ]);
            exit;

        }
        
    }
}
<?php

namespace App\Middleware;

use App\Security\AccessControl;
use flight\Engine;

class AuthMiddleware
{
    private Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    /**
     * @param array<string, mixed> $params
     */
    public function before(array $params): void
    {
        if (!AccessControl::isAuthenticated()) {
            $this->app->redirect('/login');
            exit;
        }
    }
}
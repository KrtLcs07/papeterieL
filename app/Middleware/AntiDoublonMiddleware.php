<?php

declare(strict_types=1);

namespace App\Middleware;

use flight\Engine;

class AntiDoublonMiddleware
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
        $numero = $this->app->request()->data->envoi_id ?? null;
        if (!is_string($numero) || $numero === '') {
            return;
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $dejaRecus = $_SESSION['envois'] ?? [];
        if (in_array($numero, $dejaRecus, true)) {
            $this->app->halt(409, 'Ce formulaire a déjà été envoyé : rien n’a été créé en double. Revenez à la liste.');
            return;
        }

        // On garde les 50 derniers numéros
        $dejaRecus[] = $numero;
        $_SESSION['envois'] = array_slice($dejaRecus, -50);
    }
}

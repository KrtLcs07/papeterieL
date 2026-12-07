<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

use App\Controller\HomeController;
use App\Controller\PostController;
use App\Middleware\SecurityHeadersMiddleware;
use App\Utils\DatabaseFactory;
use flight\net\Router;
use App\Controller\ClientController;

$router->group('', function (Router $router) use ($config) {
    $router->get('/', [HomeController::class, 'index']);
    $router->get('/clients/@id:[0-9]+', [ClientController::class, 'detail']);
    $router->get('/clients', [ClientController::class, 'index']);
    $router->get('/clients/creer', [ClientController::class, 'creer']);
$router->post('/clients', [ClientController::class, 'enregistrer']);
$router->get('/clients/@id:[0-9]+/modifier', [ClientController::class, 'modifier']);
$router->post('/clients/@id:[0-9]+', [ClientController::class, 'mettreAJour']);
$router->get('/clients/@id:[0-9]+/supprimer', [ClientController::class, 'confirmerSuppression']);
$router->post('/clients/@id:[0-9]+/supprimer', [ClientController::class, 'supprimer']);

    // Posts demo requires SimplePdo (PostController). Skip when DB is disabled.
    if (DatabaseFactory::isEnabled($config)) {
        $router->get('/posts', [PostController::class, 'index']);
        $router->get('/posts/@id:[0-9]+', [PostController::class, 'show']);

        $router->group('/api', function (Router $router) {
            $router->get('/posts', [PostController::class, 'apiIndex']);
            $router->get('/posts/@id:[0-9]+', [PostController::class, 'apiShow']);
        });
    }
}, [SecurityHeadersMiddleware::class]);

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
use App\Controller\ProduitController;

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
$router->get('/produits', [ProduitController::class, 'index']);
$router->get('/produits/@id:[0-9]+', [ProduitController::class, 'detail']);
$router->get('/produits/creer', [ProduitController::class, 'creer']);
$router->post('/produits', [ProduitController::class, 'enregistrer']);
$router->get('/produits/@id:[0-9]+/modifier', [ProduitController::class, 'modifier']);
$router->post('/produits/@id:[0-9]+', [ProduitController::class, 'mettreAJour']);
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

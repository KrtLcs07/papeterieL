<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

use App\Middleware\AuthMiddleware;
use flight\net\Router;
use App\Controller\AuthController;
use App\Controller\CommandeController;
use App\Controller\HomeController;
use App\Middleware\SecurityHeadersMiddleware;
use App\Utils\DatabaseFactory;
use App\Controller\ClientController;


$router->group('', function (Router $router) use ($app) {
    $router->get('/', [HomeController::class, 'index']);

    $router->get('/login', [AuthController::class, 'index']);
    $router->post('/login', [AuthController::class, 'login']);

    $router->get('/register', [AuthController::class, 'register']);
    $router->post('/register', [AuthController::class, 'doRegister']);
    $router->post('/logout', [AuthController::class, 'logout']);

    $router->group('/commandes', function (Router $router) use ($app) {
        $router->get('/creer', [CommandeController::class, 'creer']);
        $router->post('/creer', [CommandeController::class, 'enregistrer']);
        $router->get('/@id:[0-9]+/confirmation', [CommandeController::class, 'confirmationUtilisateur']);
        $router->post('/@id:[0-9]+/decision', [CommandeController::class, 'deciderUtilisateur']);

        $router->group('', function (Router $router) {
            $router->get('/mes-brouillons', [CommandeController::class, 'brouillonsUtilisateur']);
        }, [new AuthMiddleware($app, ['utilisateur'])]);

        $router->group('', function (Router $router) {
            $router->get('', [CommandeController::class, 'index']);
            $router->get('/@id:[0-9]+', [CommandeController::class, 'detail']);
            $router->post('/@id:[0-9]+/statut', [CommandeController::class, 'changerStatut']);
        }, [new AuthMiddleware($app, ['manager'])]);
    }, [new AuthMiddleware($app)]);

    
   $router->group('/clients', function (Router $router) use ($app) {
    $router->get('', [ClientController::class, 'index']);
    $router->get('/@id:[0-9]+', [ClientController::class, 'detail']);

    $router->group('', function (Router $router) {
        $router->get('/creer', [ClientController::class, 'creer']);
        $router->post('', [ClientController::class, 'enregistrer']);
        $router->get('/@id:[0-9]+/modifier', [ClientController::class, 'modifier']);
        $router->post('/@id:[0-9]+', [ClientController::class, 'mettreAJour']);
        $router->get('/@id:[0-9]+/supprimer', [ClientController::class, 'confirmerSuppression']);
        $router->post('/@id:[0-9]+/supprimer', [ClientController::class, 'supprimer']);
    }, [new AuthMiddleware($app, ['admin'])]);

}, [new AuthMiddleware($app, ['utilisateur', 'admin'])]);

}, [SecurityHeadersMiddleware::class]);

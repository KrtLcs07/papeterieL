<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

use App\Middleware\AuthMiddleware;
use App\Middleware\EmailVerifieMiddleware;
use flight\net\Router;
use App\Controller\AdminController;
use App\Controller\CorbeilleController;
use App\Controller\AuthController;
use App\Controller\CommandeController;
use App\Controller\DashboardController;
use App\Controller\HomeController;
use App\Middleware\SecurityHeadersMiddleware;
use App\Controller\ClientController;
use App\Controller\ProduitController;
use App\Controller\ProfilController;
use App\Controller\PreferencesController;
use App\Controller\VerificationEmailController;
use App\Controller\MotDePasseOublieController;

$router->group('', function (Router $router) use ($app) {
    $router->get('/', function () use ($app) {
        $app->redirect('/login');
    });

    $router->get('/login', [AuthController::class, 'index']);
    $router->post('/login', [AuthController::class, 'login']);

    $router->get('/register', [AuthController::class, 'register']);
    $router->post('/register', [AuthController::class, 'doRegister']);
    $router->post('/logout', [AuthController::class, 'logout']);
    $router->get('/mot-de-passe-oublie', [MotDePasseOublieController::class, 'demande']);
    $router->post('/mot-de-passe-oublie', [MotDePasseOublieController::class, 'envoyer']);
    $router->get('/emails-simules', [MotDePasseOublieController::class, 'emailsSimules']);
    $router->get('/reinitialiser', [MotDePasseOublieController::class, 'formulaire']);
    $router->post('/reinitialiser', [MotDePasseOublieController::class, 'changer']);
    $router->get('/verifier-email', [VerificationEmailController::class, 'verifier']);

    $router->group('/dashboard', function (Router $router) {
        $router->get('', [DashboardController::class, 'index']);
    }, [new AuthMiddleware($app, ['manager', 'gestionnaire', 'administrateur'])]);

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
    }, [new AuthMiddleware($app), EmailVerifieMiddleware::class]);

    $router->group('/clients', function (Router $router) use ($app) {
        $router->get('', [ClientController::class, 'index']);
        $router->get('/@id:[0-9]+', [ClientController::class, 'detail']);

    $router->group('', function (Router $router) {
            $router->get('/creer', [ClientController::class, 'creer']);
            $router->post('', [ClientController::class, 'enregistrer']);
            $router->get('/@id:[0-9]+/modifier', [ClientController::class, 'modifier']);
            $router->post('/@id:[0-9]+/supprimer', [ClientController::class, 'supprimer']);
            $router->get('/@id:[0-9]+/supprimer', [ClientController::class, 'confirmerSuppression']);
            $router->post('/@id:[0-9]+', [ClientController::class, 'mettreAJour']);
            $router->post('/@id:[0-9]+/supprimer-definitivement', [ClientController::class, 'supprimerDefinitivement']);
            }, [new AuthMiddleware($app, ['administrateur'])]);
    }, [new AuthMiddleware($app, ['utilisateur', 'administrateur'])]);

    $router->group('/produits', function (Router $router) use ($app) {
        $router->get('', [ProduitController::class, 'index']);
        $router->get('/@id:[0-9]+', [ProduitController::class, 'detail']);

        $router->group('', function (Router $router) {
            $router->get('/creer', [ProduitController::class, 'creer']);
            $router->post('', [ProduitController::class, 'enregistrer']);
            $router->get('/@id:[0-9]+/modifier', [ProduitController::class, 'modifier']);
            $router->post('/@id:[0-9]+', [ProduitController::class, 'mettreAJour']);
            $router->get('/@id:[0-9]+/supprimer', [ProduitController::class, 'confirmerSuppression']);
            $router->post('/@id:[0-9]+/supprimer', [ProduitController::class, 'supprimer']);
        }, [new AuthMiddleware($app, ['gestionnaire'])]);

        $router->group('', function (Router $router) {
            $router->post('/@id:[0-9]+/supprimer-definitivement', [ProduitController::class, 'supprimerDefinitivement']);
        }, [new AuthMiddleware($app, ['administrateur'])]);
    }, [new AuthMiddleware($app, ['utilisateur', 'gestionnaire', 'administrateur'])]);

    $router->group('/preferences', function (Router $router) {
        $router->get('', [PreferencesController::class, 'afficher']);
        $router->post('', [PreferencesController::class, 'enregistrer']);
    }, [new AuthMiddleware($app)]);

    $router->group('/profil', function (Router $router) {
        $router->get('', [ProfilController::class, 'afficher']);
        $router->post('', [ProfilController::class, 'enregistrer']);
        $router->post('/mot-de-passe', [ProfilController::class, 'changerMotDePasse']);
    }, [new AuthMiddleware($app)]);
    $router->group('/verification', function (Router $router) {
        $router->get('', [VerificationEmailController::class, 'attente']);
        $router->post('', [VerificationEmailController::class, 'renvoyer']);
    }, [new AuthMiddleware($app)]);
    $router->group('/corbeille', function (Router $router) {
        $router->get('', [CorbeilleController::class, 'index']);
        $router->post('/@type:[a-z]+/@id:[0-9]+/restaurer', [CorbeilleController::class, 'restaurer']);
        $router->post('/@type:[a-z]+/@id:[0-9]+/supprimer', [CorbeilleController::class, 'supprimer']);
    }, [new AuthMiddleware($app, ['administrateur'])]);

    $router->group('/admin', function (Router $router) {
        $router->get('/utilisateurs', [AdminController::class, 'utilisateurs']);
        $router->post('/utilisateurs/@id:[0-9]+/role', [AdminController::class, 'changerRole']);
        $router->get('/journal', [AdminController::class, 'journal']);
    }, [new AuthMiddleware($app, ['administrateur'])]);
}, [SecurityHeadersMiddleware::class, \App\Middleware\AntiDoublonMiddleware::class]);
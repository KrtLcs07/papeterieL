
<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

use App\Controller\api\v1\CommandeControllerV1;
use App\Controller\api\v2\CommandeControllerV2;
use App\api\Reponse;
use App\api\DeprecationMiddleware;
use App\Middleware\AuthMiddleware;
use flight\net\Router;



Flight::group('/api/v1', function () {
    Flight::route('GET /commandes',      [CommandeControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id:[0-9]+',  [CommandeControllerV1::class, 'lire']);
    Flight::route('POST /commandes',               [CommandeControllerV1::class, 'creer']);
    Flight::route('PUT /commandes/@id:[0-9]+',     [CommandeControllerV1::class, 'modifier']);
    Flight::route('DELETE /commandes/@id:[0-9]+',  [CommandeControllerV1::class, 'supprimer']);
},[new DeprecationMiddleware()]);

Flight::group('/api/v2', function () {
    Flight::route('GET /commandes', [CommandeControllerV2::class, 'lister']);
    Flight::route('GET /commandes/@id:[0-9]+', [CommandeControllerV2::class, 'lire']);
    Flight::route('POST /commandes', [CommandeControllerV2::class, 'creer']);
    Flight::route('PUT /commandes/@id:[0-9]+', [CommandeControllerV2::class, 'modifier']);
    Flight::route('DELETE /commandes/@id:[0-9]+', [CommandeControllerV2::class, 'supprimer']);
});

Flight::map('notFound', function () {
    if (str_starts_with(Flight::request()->url, '/api')) {
        Reponse::erreur('Route introuvable', 404);
    } else {
        Flight::app()->_notFound();  
    }
});
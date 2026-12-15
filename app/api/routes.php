
<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

use App\Controller\api\v1\CommandeControllerV1;
use App\Middleware\AuthMiddleware;
use flight\net\Router;



Flight::group('/api/v1', function () {
    Flight::route('GET /commandes',      [CommandeControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id:[0-9]+',  [CommandeControllerV1::class, 'lire']);
});
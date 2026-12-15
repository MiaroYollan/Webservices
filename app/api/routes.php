<?php

/** @var \flight\net\Router $router */
/** @var \flight\Engine<object> $app */

use App\Api\DeprecationMiddleware;
use App\Api\V1\CommandeControllerV1;
use App\Api\V2\CommandeControllerV2;
use flight\net\Router;

$router->group('/api', function (Router $router): void {
    $router->group('/v1', function (Router $router): void {
        $router->get('/commandes', [CommandeControllerV1::class, 'lister']);
        $router->get('/commandes/@id:[0-9]+', [CommandeControllerV1::class, 'lire']);
        $router->post('/commandes', [CommandeControllerV1::class, 'creer']);
        $router->put('/commandes/@id:[0-9]+', [CommandeControllerV1::class, 'modifier']);
        $router->delete('/commandes/@id:[0-9]+', [CommandeControllerV1::class, 'supprimer']);
    }, [DeprecationMiddleware::class]);

    $router->group('/v2', function (Router $router): void {
        $router->get('/commandes', [CommandeControllerV2::class, 'lister']);
        $router->get('/commandes/@id:[0-9]+', [CommandeControllerV2::class, 'lire']);
        $router->post('/commandes', [CommandeControllerV2::class, 'creer']);
        $router->put('/commandes/@id:[0-9]+', [CommandeControllerV2::class, 'modifier']);
        $router->delete('/commandes/@id:[0-9]+', [CommandeControllerV2::class, 'supprimer']);
    });
}, [\App\Middleware\SecurityHeadersMiddleware::class]);


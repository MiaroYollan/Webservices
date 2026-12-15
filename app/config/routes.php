<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

use App\Controller\HomeController;
use App\Controller\CommandeController;
use App\Controller\PostController;
use App\Middleware\SecurityHeadersMiddleware;
use App\Utils\DatabaseFactory;
use flight\net\Router;

$router->group('', function (Router $router) use ($config) {
    $router->get('/', [HomeController::class, 'index']);

    // Posts demo requires SimplePdo (PostController). Skip when DB is disabled.
    if (DatabaseFactory::isEnabled($config)) {
        $router->get('/posts', [PostController::class, 'index']);
        $router->get('/posts/@id:[0-9]+', [PostController::class, 'show']);
        $router->get('/commandes', [CommandeController::class, 'index']);
        $router->get('/commandes/@id:[0-9]+', [CommandeController::class, 'show']);

        $router->group('/api', function (Router $router) {
            $router->get('/posts', [PostController::class, 'apiIndex']);
            $router->get('/posts/@id:[0-9]+', [PostController::class, 'apiShow']);
        });
    }
}, [SecurityHeadersMiddleware::class]);

if (DatabaseFactory::isEnabled($config)) {
    require __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'Api' . DIRECTORY_SEPARATOR . 'routes.php';
}

$app->map('notFound', function () use ($app): void {
    $path = (string) $app->request()->url;
    if ($path === '/api' || strpos($path, '/api/') === 0) {
        $app->json(['erreur' => 'Route introuvable'], 404);
        return;
    }
    $app->response()->status(404)->write('<h1>404 Not Found</h1><p>Page introuvable.</p>');
});

$app->map('methodNotFound', function ($route) use ($app): void {
    $path = (string) $app->request()->url;
    if ($path === '/api' || strpos($path, '/api/') === 0) {
        $app->json(['erreur' => 'Verbe HTTP non autorisé'], 405);
        return;
    }
    $app->halt(405, 'Method Not Allowed');
});

<?php

use App\api\v1\CommandeControllerV1;
use App\api\Reponse;

Flight::group('/api/v1', function () {
    Flight::route('GET /commandes',      [CommandeControllerV1::class, 'lister']);
    Flight::route('GET /commandes/@id',  [CommandeControllerV1::class, 'lire']);
});

Flight::map('notFound', function () {
    if (str_starts_with(Flight::request()->url, '/api')) {
        Reponse::erreur('Route introuvable', 404);
    } else {
        // page 404 HTML existante
        Flight::halt(404, '<h1>404 Not Found</h1><p>Page introuvable.</p>');
    }
});

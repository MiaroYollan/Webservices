<?php
Flight::group('/api/v1', function () {
    Flight::route('GET /commandes',      ['CommandeControllerV1', 'lister']);
    Flight::route('GET /commandes/@id',  [CommandeControllerV1::class, 'lire']);
});

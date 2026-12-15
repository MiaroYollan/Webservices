<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Commande;
use flight\database\SimplePdo;
use flight\Engine;

final class CommandeController
{
    /** @var Engine<object> */
    private $app;
    /** @var Commande */
    private $commandes;

    /** @param Engine<object> $app */
    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->commandes = new Commande($db);
    }

    public function index(): void
    {
        $this->app->render('commandes/index', ['commandes' => $this->commandes->lister()]);
    }

    /** @param string|int $id */
    public function show($id): void
    {
        $commande = $this->commandes->trouver((int) $id);
        if ($commande === null) {
            $this->app->halt(404, 'Commande introuvable');
            return;
        }
        $this->app->render('commandes/show', ['commande' => $commande]);
    }
}

<?php

declare(strict_types=1);

namespace App\Api\V1;

use App\Api\Reponse;
use App\Model\Commande;
use flight\database\SimplePdo;
use flight\Engine;

final class CommandeControllerV1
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

    public function lister(): void
    {
        $rows = array_map([CommandePresenterV1::class, 'presenter'], $this->commandes->lister());
        Reponse::ok($this->app, $rows);
    }

    /** @param string|int $id */
    public function lire($id): void
    {
        $row = $this->commandes->trouver((int) $id);
        if ($row === null) {
            Reponse::erreur($this->app, 'Commande introuvable', 404);
            return;
        }
        Reponse::ok($this->app, CommandePresenterV1::presenter($row));
    }

    public function creer(): void
    {
        $data = $this->lireCorps();
        if ($data === null) {
            Reponse::erreur($this->app, 'Corps JSON invalide', 400);
            return;
        }
        $errors = Commande::valider($data);
        if ($errors !== []) {
            Reponse::erreur($this->app, $this->messageErreurs($errors), 400);
            return;
        }
        $id = $this->commandes->creer($data);
        $this->app->response()->header('Location', '/api/v1/commandes/' . $id);
        $row = $this->commandes->trouver($id);
        Reponse::ok($this->app, $row === null ? ['id' => $id] : CommandePresenterV1::presenter($row), 201);
    }

    /** @param string|int $id */
    public function modifier($id): void
    {
        $data = $this->lireCorps();
        if ($data === null) {
            Reponse::erreur($this->app, 'Corps JSON invalide', 400);
            return;
        }
        $errors = Commande::valider($data);
        if ($errors !== []) {
            Reponse::erreur($this->app, $this->messageErreurs($errors), 400);
            return;
        }
        if (!$this->commandes->modifier((int) $id, $data)) {
            Reponse::erreur($this->app, 'Commande introuvable', 404);
            return;
        }
        $row = $this->commandes->trouver((int) $id);
        Reponse::ok($this->app, $row === null ? [] : CommandePresenterV1::presenter($row));
    }

    /** @param string|int $id */
    public function supprimer($id): void
    {
        if (!$this->commandes->supprimer((int) $id)) {
            Reponse::erreur($this->app, 'Commande introuvable', 404);
            return;
        }
        $this->app->response()->status(204)->clearBody();
    }

    /** @return array<string,mixed>|null */
    private function lireCorps(): ?array
    {
        $data = json_decode($this->app->request()->getBody(), true);
        return is_array($data) ? $data : null;
    }

    /** @param array<string,string> $errors */
    private function messageErreurs(array $errors): string
    {
        $messages = [];
        foreach ($errors as $field => $message) {
            $messages[] = $field . ' : ' . $message;
        }
        return implode('; ', $messages);
    }
}

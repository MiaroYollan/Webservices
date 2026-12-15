<?php

declare(strict_types=1);

namespace App\Api\V2;

use App\Api\Reponse;
use App\Model\Commande;
use flight\database\SimplePdo;
use flight\Engine;

final class CommandeControllerV2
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
        $query = $this->app->request()->query;
        $page = max(1, (int) ($query['page'] ?? 1));
        $limite = max(1, min(100, (int) ($query['limite'] ?? 10)));
        $statut = isset($query['statut']) ? (string) $query['statut'] : null;
        if ($statut !== null && !in_array($statut, ['en_attente', 'payee', 'annulee'], true)) {
            Reponse::erreurV2($this->app, 'VALIDATION', 'Paramètre invalide', ['statut' => 'statut invalide']);
            return;
        }

        $total = $this->commandes->compter($statut);
        $rows = $this->commandes->lister($statut, $limite, ($page - 1) * $limite);
        $data = array_map([CommandePresenterV2::class, 'presenter'], $rows);
        Reponse::ok($this->app, [
            'data' => $data,
            'meta' => ['page' => $page, 'limite' => $limite, 'total' => $total],
        ]);
    }

    /** @param string|int $id */
    public function lire($id): void
    {
        $row = $this->commandes->trouver((int) $id);
        if ($row === null) {
            Reponse::erreurV2($this->app, 'NOT_FOUND', 'Commande introuvable', [], 404);
            return;
        }
        Reponse::ok($this->app, ['data' => CommandePresenterV2::presenter($row)]);
    }

    public function creer(): void
    {
        $data = $this->lireCorps();
        if ($data === null) {
            Reponse::erreurV2($this->app, 'INVALID_JSON', 'Corps JSON invalide');
            return;
        }
        $errors = Commande::valider($data);
        if ($errors !== []) {
            Reponse::erreurV2($this->app, 'VALIDATION', 'Données invalides', $errors);
            return;
        }
        $id = $this->commandes->creer($data);
        $this->app->response()->header('Location', '/api/v2/commandes/' . $id);
        $row = $this->commandes->trouver($id);
        Reponse::ok($this->app, ['data' => $row === null ? ['id' => $id] : CommandePresenterV2::presenter($row)], 201);
    }

    /** @param string|int $id */
    public function modifier($id): void
    {
        $data = $this->lireCorps();
        if ($data === null) {
            Reponse::erreurV2($this->app, 'INVALID_JSON', 'Corps JSON invalide');
            return;
        }
        $errors = Commande::valider($data);
        if ($errors !== []) {
            Reponse::erreurV2($this->app, 'VALIDATION', 'Données invalides', $errors);
            return;
        }
        if (!$this->commandes->modifier((int) $id, $data)) {
            Reponse::erreurV2($this->app, 'NOT_FOUND', 'Commande introuvable', [], 404);
            return;
        }
        $row = $this->commandes->trouver((int) $id);
        Reponse::ok($this->app, ['data' => $row === null ? [] : CommandePresenterV2::presenter($row)]);
    }

    /** @param string|int $id */
    public function supprimer($id): void
    {
        if (!$this->commandes->supprimer((int) $id)) {
            Reponse::erreurV2($this->app, 'NOT_FOUND', 'Commande introuvable', [], 404);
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
}

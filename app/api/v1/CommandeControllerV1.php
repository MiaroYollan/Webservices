<?php

namespace App\api\v1;

use App\Model\CommandeModel;
use Flight;

class CommandeControllerV1
{
    public static function lister(): void
    {
        $liste = CommandeModel::lister();
        Flight::json($liste);
    }

    public static function lire(string $id): void
    {
        $id = (int) $id;
        // TODO : trouver la commande, répondre 200 avec l'objet
        //        ou 404 si elle n'existe pas (voir partie 3)
        $commande = null;
        foreach (CommandeModel::lister() as $item) {
            $itemId = is_array($item)
                ? ($item['id'] ?? $item['id_commande'] ?? null)
                : ($item->id ?? $item->id_commande ?? null);

            if ((int) $itemId === $id) {
                $commande = $item;
                break;
            }
        }
        if ($commande) {
            Flight::json($commande);
        } else {
            Flight::json(['erreur' => 'Commande non trouvée'], 404);
        }
    }
}

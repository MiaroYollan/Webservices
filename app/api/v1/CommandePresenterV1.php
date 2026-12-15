<?php

declare(strict_types=1);

namespace App\Api\V1;

final class CommandePresenterV1
{
    /** @param array<string,mixed> $commande @return array<string,mixed> */
    public static function presenter(array $commande): array
    {
        return [
            'id' => (int) $commande['id'],
            'client' => (string) $commande['client'],
            'montant' => (int) $commande['montant'],
            'statut' => (string) $commande['statut'],
            'date_cmd' => (string) $commande['date_cmd'],
        ];
    }
}

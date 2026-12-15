<?php

namespace App\Model;

use Flight;
use PDO;

class CommandeModel
{
    public static function lister(): array
    {
        $pdo = Flight::db();
        return $pdo->query('SELECT * FROM commandes ORDER BY id')
                   ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(int $id): ?array
    {
        $pdo = Flight::db();
        $stmt = $pdo->prepare('SELECT * FROM commandes WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(array $data): int
    {
        $pdo = Flight::db();
        $stmt = $pdo->prepare('INSERT INTO commandes (client_id, date, total) VALUES (?, ?, ?)');
        $stmt->execute([$data['client_id'], $data['date'], $data['total']]);
        return $pdo->lastInsertId();
    }

    public static function modifier(int $id, array $data): bool
    {
        $pdo = Flight::db();
        $stmt = $pdo->prepare('UPDATE commandes SET client_id = ?, date = ?, total = ? WHERE id = ?');
        $stmt->execute([$data['client_id'], $data['date'], $data['total'], $id]);
        return $stmt->rowCount() > 0;
    }

    public static function supprimer(int $id): bool
    {
        $pdo = Flight::db();
        $stmt = $pdo->prepare('DELETE FROM commandes WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }
}
    
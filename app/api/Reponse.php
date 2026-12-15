<?php

declare(strict_types=1);

namespace App\Api;

use flight\Engine;

final class Reponse
{
    /** @param mixed $data */
    public static function ok(Engine $app, $data, int $code = 200): void
    {
        $app->json($data, $code, true, 'utf-8', JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public static function erreur(Engine $app, string $message, int $code): void
    {
        self::ok($app, ['erreur' => $message], $code);
    }

    /** @param array<string,string> $champs */
    public static function erreurV2(Engine $app, string $code, string $message, array $champs = [], int $status = 400): void
    {
        /** @var array<string,mixed> $error */
        $error = ['code' => $code, 'message' => $message];
        if ($champs !== []) {
            $error['champs'] = $champs;
        }
        self::ok($app, ['erreur' => $error], $status);
    }
}

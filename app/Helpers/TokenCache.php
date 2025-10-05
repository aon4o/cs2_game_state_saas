<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Models\CSToken;
use Illuminate\Support\Facades\Cache;

class TokenCache
{
    /**
     * @param  CSToken  $token
     *
     * @return array
     */
    public static function bombPlantedAtCache(CSToken $token): array
    {
        return [
            'key' => "$token->token.bomb_planted_at",
            'ttl' => 40,
        ];
    }

    /**
     * @param  CSToken  $token
     *
     * @return void
     */
    public static function setBombPlantedAt(CSToken $token): void
    {
        $cache = self::bombPlantedAtCache($token);

        Cache::remember($cache['key'], $cache['ttl'], fn () => now()->toIso8601String());
    }

    /**
     * @param  CSToken  $token
     *
     * @return mixed
     */
    public static function getBombPlantedAt(CSToken $token): mixed
    {
        $cache = self::bombPlantedAtCache($token);

        return Cache::get($cache['key']);
    }

    public static function clearBombPlantedAt(CSToken $token): void
    {
        Cache::forget(self::bombPlantedAtCache($token)['key']);
    }
}

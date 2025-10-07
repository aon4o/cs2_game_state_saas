<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Models\Integration;
use Illuminate\Support\Facades\Cache;

class IntegrationCache
{
    /**
     * @param  Integration  $integration
     *
     * @return array
     */
    public static function bombPlantedAtCache(Integration $integration): array
    {
        return [
            'key' => "$integration->token.bomb_planted_at",
            'ttl' => 40,
        ];
    }

    /**
     * @param  Integration  $integration
     *
     * @return void
     */
    public static function setBombPlantedAt(Integration $integration): void
    {
        $cache = self::bombPlantedAtCache($integration);

        Cache::remember($cache['key'], $cache['ttl'], fn () => now()->toIso8601String());
    }

    /**
     * @param  Integration  $integration
     *
     * @return mixed
     */
    public static function getBombPlantedAt(Integration $integration): mixed
    {
        $cache = self::bombPlantedAtCache($integration);

        return Cache::get($cache['key']);
    }

    /**
     * @param  Integration  $integration
     *
     * @return void
     */
    public static function clearBombPlantedAt(Integration $integration): void
    {
        Cache::forget(self::bombPlantedAtCache($integration)['key']);
    }
}

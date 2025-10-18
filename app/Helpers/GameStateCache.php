<?php

declare(strict_types=1);

namespace App\Helpers;

use Aon4o\Cs2GsiParser\GameState;
use App\Models\Integration;
use Illuminate\Support\Facades\Cache;

class GameStateCache
{
    /**
     * @param  Integration  $integration
     *
     * @return string
     */
    public static function cacheKey(Integration $integration): string
    {
        return "$integration->token.gsi";
    }

    /**
     * @param  Integration  $integration
     * @param  GameState  $game_state
     *
     * @return void
     */
    public static function set(Integration $integration, GameState $game_state): void
    {
        $cache_key = self::cacheKey($integration);

        Cache::rememberForever($cache_key, fn () => $game_state);
    }

    /**
     * @param  Integration  $integration
     *
     * @return mixed
     */
    public static function get(Integration $integration): mixed
    {
        $cache_key = self::cacheKey($integration);

        return Cache::get($cache_key);
    }

    /**
     * @param  Integration  $integration
     *
     * @return void
     */
    public static function clear(Integration $integration): void
    {
        Cache::forget(self::cacheKey($integration));
    }
}

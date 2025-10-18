<?php

declare(strict_types=1);

namespace App\Helpers;

use Aon4o\Cs2GsiParser\Enums\Custom\Event;
use Aon4o\Cs2GsiParser\Enums\RoundBombState;
use Aon4o\Cs2GsiParser\Enums\RoundPhase;
use Aon4o\Cs2GsiParser\EventExtractor;
use Aon4o\Cs2GsiParser\GameState;
use App\Events\BombPlanted;
use App\Events\RoundEnded;
use App\Models\Integration;

class IntegrationEvent
{
    public static function determineAndDispatch(GameState $game_state, Integration $integration): void
    {
        $events = [];

        $previous = GameStateCache::get($integration);

        $events_to_check = new EventExtractor($previous, $game_state)->allEvents();

        if (
            in_array(Event::ROUND_BOMB_STATE_CHANGED, $events_to_check)
            && $game_state->round?->bomb == RoundBombState::PLANTED
        ) {
            $events[] = BombPlanted::class;
        }

        if (
            in_array(Event::ROUND_PHASE_CHANGED, $events_to_check)
            && $game_state->round?->phase === RoundPhase::OVER
        ) {
            $events[] = RoundEnded::class;
        }

        foreach ($events as $event) {
            $event::broadcast($game_state, $integration);
        }

        GameStateCache::set($integration, $game_state);
    }
}

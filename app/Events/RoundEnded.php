<?php

declare(strict_types=1);

namespace App\Events;

use Aon4o\Cs2GsiParser\GameState;
use App\Contracts\IntegrationEvent;
use App\Helpers\IntegrationCache;
use App\Models\Integration;

class RoundEnded extends IntegrationEvent
{
    public function __construct(public GameState $game_state, public Integration $integration)
    {
        parent::__construct($game_state, $integration);

        IntegrationCache::clearBombPlantedAt($integration);
    }
}

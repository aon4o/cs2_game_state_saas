<?php

namespace App\Helpers;

use App\Events\BombPlanted;
use App\Events\RoundEnded;
use App\Http\Requests\API\EventRequest;
use App\Models\CSToken;

class IntegrationEvent
{
    public static function determineAndDispatch(EventRequest $request, CSToken $token): void
    {
        event(new BombPlanted($request, $token));
        $event = null;

        if (self::isBombPlanted($request)) {
            $event = BombPlanted::class;
        } elseif (self::isRoundEnded($request)) {
            $event = RoundEnded::class;
        }

        if ($event) {
            $event::broadcast($request, $token);
        }
    }

    /**
     * @param  EventRequest  $request
     *
     * @return bool
     */
    public static function isBombPlanted(EventRequest $request): bool
    {
        return $request->input('added.round.bomb') === true;
    }

    /**
     * @param  EventRequest  $request
     *
     * @return bool
     */
    public static function isRoundEnded(EventRequest $request): bool
    {
        return $request->input('round.phase') === 'over';
    }
}

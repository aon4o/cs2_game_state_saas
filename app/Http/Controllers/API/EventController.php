<?php

declare(strict_types=1);

namespace App\Http\Controllers\API;

use Aon4o\Cs2GsiParser\GameState;
use App\Helpers\IntegrationEvent;
use App\Http\Requests\API\EventRequest;
use App\Models\Integration;
use Illuminate\Http\JsonResponse;

class EventController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(EventRequest $request): JsonResponse
    {
        $integration = Integration::firstWhere('token', $request->input('auth.token'));

        if (! $integration) {
            return response()->json(['message' => 'Invalid token'], 401);
        }

        IntegrationEvent::determineAndDispatch(GameState::from($request->toArray()), $integration);

        return response()->json(['ok' => true]);
    }
}

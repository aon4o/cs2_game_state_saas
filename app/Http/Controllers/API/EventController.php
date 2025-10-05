<?php

declare(strict_types=1);

namespace App\Http\Controllers\API;

use App\Helpers\IntegrationEvent;
use App\Http\Requests\API\EventRequest;
use App\Models\CSToken;
use Illuminate\Http\JsonResponse;

class EventController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(EventRequest $request): JsonResponse
    {
        $token = CSToken::where('token', $request->input('auth.token'))->first();

        if (! $token) {
            return response()->json(['message' => 'Invalid token'], 401);
        }

        IntegrationEvent::determineAndDispatch($request, $token);

        return response()->json(['ok' => true]);
    }
}

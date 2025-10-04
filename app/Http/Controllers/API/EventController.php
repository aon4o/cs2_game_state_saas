<?php

namespace App\Http\Controllers\API;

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

        return response()->json(['ok' => true]);
    }
}

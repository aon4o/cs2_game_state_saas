<?php

namespace App\Broadcasting;

use App\Models\CSToken;
use App\Models\User;

class IntegrationChannel
{
    /**
     * Create a new channel instance.
     */
    public function __construct() {}

    /**
     * Authenticate the user's access to the channel.
     */
    public function join(User $user, string $token): array|bool
    {
        $token = CSToken::where('token', $token)->first();

        if (! $token) {
            return false;
        }

        return $token->user_id === $user->id;
    }
}

<?php

declare(strict_types=1);

namespace App\Broadcasting;

use App\Models\CSToken;
use App\Models\User;

class IntegrationChannel
{
    /**
     * Authenticate the user's access to the channel.
     *
     * For presence channels, return the user info array. This also includes
     * the current integration timer start info so the frontend can start
     * its countdown immediately on subscription.
     */
    public function join(User $user, string $token): array|bool
    {
        $token = CSToken::where('token', $token)->first();

        if (! $token) {
            return false;
        }

        if ($token->user_id !== $user->id) {
            return false;
        }

        return $token->connectionInfo();
    }
}

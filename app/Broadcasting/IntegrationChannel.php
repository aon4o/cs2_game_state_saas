<?php

declare(strict_types=1);

namespace App\Broadcasting;

use App\Models\Integration;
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
        $integration = Integration::firstWhere('token', $token);

        if (! $integration) {
            return false;
        }

        if ($integration->user_id !== $user->id) {
            return false;
        }

        return $integration->connectionInfo();
    }
}

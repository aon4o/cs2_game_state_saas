<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Helpers\AuthHelper;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Laravel\Socialite\Facades\Socialite;

class SteamLoginController
{
    public function show(): RedirectResponse
    {
        return Socialite::driver('steam')->redirect();
    }

    public function create(): RedirectResponse
    {
        $steam_user = Socialite::driver('steam')->user();

        // TODO: Try to get verified status from Steam API
        $client = User::where('social_auth->steam', $steam_user->getId())->first();

        if (! $client) {
            $client = User::where('email', $steam_user->getEmail())->first();

            $client?->update([
                'social_auth' => ['steam' => $steam_user->getId()],
            ]);
        }

        if (! $client) {
            $client = AuthHelper::register(
                $steam_user->getName(),
                $steam_user->getNickname(),
                $steam_user->getEmail(),
                social_auth: ['steam' => $steam_user->getId()],
            );
        }

        return AuthHelper::login($client);
    }
}

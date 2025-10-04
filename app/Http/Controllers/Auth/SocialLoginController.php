<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\AuthHelper;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Laravel\Socialite\Facades\Socialite;

class SocialLoginController
{
    /**
     * @return RedirectResponse
     */
    public function discordLogin(): RedirectResponse
    {
        return Socialite::driver('discord')->redirect();
    }

    public function discordCallback(): RedirectResponse {}

    public function googleLogin(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function googleCallback(): RedirectResponse
    {
        $google_user = Socialite::driver('google')->user();

        $is_verified = (bool) ($google_user->user['verified_email'] ?? $google_user->user['email_verified'] ?? false);

        if (! $is_verified) {
            // TODO: translate
            return back()->withErrors('Google account email is not verified.');
        }

        $client = User::where('social_auth->google', $google_user->id)->first();

        if (! $client) {
            $client = User::where('email', $google_user->email)->first();

            $client?->update([
                'social_auth' => ['google' => $google_user->id],
            ]);
        }

        if (! $client) {
            $client = AuthHelper::register(
                $google_user->getName(),
                $google_user->getNickname(),
                $google_user->getEmail(),
                social_auth: ['google' => $google_user->id],
            );
        }

        if (! $client->email_verified_at) {
            $client->forceFill(['email_verified_at' => now()])->save();
        }

        return AuthHelper::login($client);
    }

    public function steamLogin(): RedirectResponse
    {
        return Socialite::driver('steam')->redirect();
    }

    public function steamCallback(): RedirectResponse {}

    public function twitchLogin(): RedirectResponse
    {
        return Socialite::driver('twitch')->redirect();
    }

    public function twitchCallback(): RedirectResponse {}
}

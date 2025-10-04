<?php

namespace App\Http\Controllers\Auth;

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

    public function googleCallback(): RedirectResponse {}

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

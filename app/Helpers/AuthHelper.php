<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;

class AuthHelper
{
    /**
     * @param  string  $name
     * @param  string  $username
     * @param  string|null  $email
     * @param  string|null  $password
     * @param  array  $social_auth
     *
     * @return User
     */
    public static function register(
        string $name,
        string $username,
        string|null $email = null,
        string|null $password = null,
        array $social_auth = [],
    ): User {
        $user = User::create(compact('name', 'username', 'email', 'password', 'social_auth'));

        event(new Registered($user));

        return $user;
    }

    public static function login(User $user): RedirectResponse
    {
        auth()->login($user, request()->boolean('remember'));

        session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    public static function logout(): RedirectResponse
    {
        auth()->logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/');
    }
}

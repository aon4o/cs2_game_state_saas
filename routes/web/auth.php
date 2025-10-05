<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\ForgottenPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\SocialLoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisterController::class, 'create'])->name('register');
    Route::post('register', [RegisterController::class, 'store'])->name('register.store');
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');

    Route::get('forgot-password', [ForgottenPasswordController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [ForgottenPasswordController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', [ResetPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [ResetPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::controller(EmailVerificationController::class)
        ->prefix('verify-email')
        ->name('verification.')
        ->group(function () {
            Route::get('', 'index')->name('notice');
            Route::post('send', 'send')->middleware('throttle:6,1')->name('send');
            Route::get('{id}/{hash}', 'verify')->middleware(['signed', 'throttle:6,1'])->name('verify');
        });

    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
});

Route::controller(SocialLoginController::class)->middleware('guest')->group(function () {
    Route::get('discord/login', 'discordLogin')->name('discord.login');
    Route::get('discord/callback', 'discordCallback')->name('discord.callback');

    Route::get('google/login', 'googleLogin')->name('google.login');
    Route::get('google/callback', 'googleCallback')->name('google.callback');

    Route::get('steam/login', 'steamLogin')->name('steam.login');
    Route::get('steam/callback', 'steamCallback')->name('steam.callback');

    Route::get('twitch/login', 'twitchLogin')->name('twitch.login');
    Route::get('twitch/callback', 'twitchCallback')->name('twitch.callback');
});

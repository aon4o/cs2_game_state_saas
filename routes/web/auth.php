<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\ForgottenPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\SteamLoginController;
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

Route::controller(SteamLoginController::class)->middleware('guest')->group(function () {
    Route::get('steam/login', 'show')->name('steam.login');
    Route::get('steam/callback', 'create')->name('steam.callback');
});

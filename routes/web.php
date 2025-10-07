<?php

declare(strict_types=1);

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IntegrationController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', WelcomeController::class)->name('home');
Route::get('dashboard', DashboardController::class)->name('dashboard');
Route::resource('integrations', IntegrationController::class);

$web_dir = File::allFiles(__DIR__ . '/web');

foreach ($web_dir as $route_file) {
    require $route_file->getPathname();
}

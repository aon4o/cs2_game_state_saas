<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Welcome'))->name('home');

Route::get('dashboard', fn () => Inertia::render('Dashboard'))->middleware(['auth', 'verified'])->name('dashboard');

$web_dir = File::allFiles(__DIR__ . '/web');

foreach ($web_dir as $route_file) {
    require $route_file->getPathname();
}

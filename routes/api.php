<?php

declare(strict_types=1);

use App\Http\Controllers\API\EventController;

Route::post('/event', EventController::class)->name('event');

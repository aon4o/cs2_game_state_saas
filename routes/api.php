<?php

use App\Http\Controllers\API\EventController;

Route::post('/event', EventController::class)->name('event');

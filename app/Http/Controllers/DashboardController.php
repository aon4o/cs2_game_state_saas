<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array
    {
        return [
            'auth',
            'verified',
        ];
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): Response
    {
        $integrations = $request->user()->integrations;

        return Inertia::render('Dashboard', compact('integrations'));
    }
}

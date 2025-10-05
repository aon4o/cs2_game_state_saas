<?php

declare(strict_types=1);

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

require_once __DIR__ . '/routing.php';
require_once __DIR__ . '/middleware.php';
require_once __DIR__ . '/exceptions.php';

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(...routing())
    ->withMiddleware(fn (Middleware $middleware) => middleware($middleware))
    ->withExceptions(fn (Exceptions $exceptions) => exceptions($exceptions))
    ->create();

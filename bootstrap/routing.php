<?php

declare(strict_types=1);

/**
 * @return array
 */
function routing(): array
{
    return [
        'web' => __DIR__ . '/../routes/web.php',
        'commands' => __DIR__ . '/../routes/console.php',
        'health' => '/up',
    ];
}

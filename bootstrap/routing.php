<?php

declare(strict_types=1);

/**
 * @return array
 */
function routing(): array
{
    return [
        'web' => base_path('routes/web.php'),
        'api' => base_path('routes/api.php'),
        'channels' => base_path('routes/channels.php'),
        'commands' => base_path('routes/console.php'),
        'health' => '/up',
    ];
}

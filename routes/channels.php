<?php

declare(strict_types=1);

use App\Broadcasting\IntegrationChannel;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('integrations.{token}', IntegrationChannel::class);

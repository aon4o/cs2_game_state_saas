<?php

use App\Broadcasting\IntegrationChannel;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('integrations.{token}', IntegrationChannel::class);

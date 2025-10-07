<?php

declare(strict_types=1);

namespace App\Events;

use App\Helpers\IntegrationCache;
use App\Http\Requests\API\EventRequest;
use App\Models\Integration;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BombPlanted implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(EventRequest $request, public Integration $integration)
    {
        IntegrationCache::setBombPlantedAt($integration);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PresenceChannel('integrations.' . $this->integration->token),
        ];
    }

    public function broadcastAs(): string
    {
        return 'bomb.planted';
    }
}

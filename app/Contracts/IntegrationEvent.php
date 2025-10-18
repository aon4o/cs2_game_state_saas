<?php

declare(strict_types=1);

namespace App\Contracts;

use Aon4o\Cs2GsiParser\GameState;
use App\Models\Integration;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

abstract class IntegrationEvent implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    /**
     * @param  GameState  $game_state
     * @param  Integration  $integration
     */
    public function __construct(public GameState $game_state, public Integration $integration) {}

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

    /**
     * @return string
     */
    public function broadcastAs(): string
    {
        $event_name = '';

        Str::of(static::class)
            ->afterLast('\\')
            ->kebab()
            ->explode('-')
            ->each(function (string $part) use (&$event_name) {
                $event_name .= "$part.";
            });

        return rtrim($event_name, '.');
    }
}

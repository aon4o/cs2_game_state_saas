<?php

declare(strict_types=1);

use Aon4o\Cs2GsiParser\GameState;
use App\Events\BombPlanted;
use App\Events\RoundEnded;
use App\Helpers\IntegrationEvent;
use App\Models\Integration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event as EventFacade;

uses(RefreshDatabase::class);

it('dispatches BombPlanted when bomb is planted', function () {
    $gs = GameState::from([
        'round' => [
            'bomb' => 'planted',
        ],
    ]);

    $integration = Integration::factory()->create();

    EventFacade::fake();

    IntegrationEvent::determineAndDispatch($gs, $integration);

    EventFacade::assertDispatched(BombPlanted::class, fn (BombPlanted $event) => $event->integration->is($integration));
});

it('dispatches RoundEnded when round is over', function () {
    $gs = GameState::from([
        'round' => [
            'phase' => 'over',
        ],
    ]);

    $integration = Integration::factory()->create();

    EventFacade::fake();

    IntegrationEvent::determineAndDispatch($gs, $integration);

    EventFacade::assertDispatched(RoundEnded::class, fn (RoundEnded $event) => $event->integration->is($integration));
});

it('does nothing when no known event detected', function () {
    $gs = GameState::from([
        'round' => [
            'phase' => 'live',
        ],
    ]);

    $integration = Integration::factory()->create();

    EventFacade::fake();

    IntegrationEvent::determineAndDispatch($gs, $integration);

    EventFacade::assertNotDispatched(BombPlanted::class);
    EventFacade::assertNotDispatched(RoundEnded::class);
});

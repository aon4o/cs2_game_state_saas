<?php

declare(strict_types=1);

use App\Events\BombPlanted;
use App\Events\RoundEnded;
use App\Helpers\IntegrationEvent;
use App\Http\Requests\API\EventRequest;
use App\Models\CSToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event as EventFacade;
use Mockery as m;

uses(RefreshDatabase::class);

it('detects bomb planted correctly', function () {
    $reqTrue = m::mock(EventRequest::class);
    $reqTrue->shouldReceive('input')->with('added.round.bomb')->andReturn(true);
    expect(IntegrationEvent::isBombPlanted($reqTrue))->toBeTrue();

    $reqFalse = m::mock(EventRequest::class);
    $reqFalse->shouldReceive('input')->with('added.round.bomb')->andReturn(false);
    expect(IntegrationEvent::isBombPlanted($reqFalse))->toBeFalse();
});

it('detects round ended correctly', function () {
    $reqOver = m::mock(EventRequest::class);
    $reqOver->shouldReceive('input')->with('round.phase')->andReturn('over');
    expect(IntegrationEvent::isRoundEnded($reqOver))->toBeTrue();

    $reqLive = m::mock(EventRequest::class);
    $reqLive->shouldReceive('input')->with('round.phase')->andReturn('live');
    expect(IntegrationEvent::isRoundEnded($reqLive))->toBeFalse();
});

it('dispatches BombPlanted when bomb is planted', function () {
    $request = m::mock(EventRequest::class);
    $request->shouldReceive('input')->with('added.round.bomb')->andReturn(true);

    // Ensure isRoundEnded check will not be called due to elseif, but stub just in case
    $request->shouldReceive('input')->with('round.phase')->andReturn(null)->byDefault();

    $token = CSToken::factory()->create();

    EventFacade::fake();

    IntegrationEvent::determineAndDispatch($request, $token);

    EventFacade::assertDispatched(BombPlanted::class, function (BombPlanted $event) use ($token) {
        return $event->token->is($token);
    });
});

it('dispatches RoundEnded when round is over', function () {
    $request = m::mock(EventRequest::class);
    $request->shouldReceive('input')->with('added.round.bomb')->andReturn(false);
    $request->shouldReceive('input')->with('round.phase')->andReturn('over');

    $token = CSToken::factory()->create();

    EventFacade::fake();

    IntegrationEvent::determineAndDispatch($request, $token);

    EventFacade::assertDispatched(RoundEnded::class, function (RoundEnded $event) use ($token) {
        return $event->token->is($token);
    });
});

it('does nothing when no known event detected', function () {
    $request = m::mock(EventRequest::class);
    $request->shouldReceive('input')->with('added.round.bomb')->andReturn(false);
    $request->shouldReceive('input')->with('round.phase')->andReturn('live');

    $token = CSToken::factory()->create();

    EventFacade::fake();

    IntegrationEvent::determineAndDispatch($request, $token);

    EventFacade::assertNotDispatched(BombPlanted::class);
    EventFacade::assertNotDispatched(RoundEnded::class);
});

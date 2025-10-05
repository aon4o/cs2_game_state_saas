<?php

declare(strict_types=1);

use App\Events\BombPlanted;
use App\Events\RoundEnded;
use App\Helpers\IntegrationEvent;
use App\Http\Requests\API\EventRequest;
use App\Models\CSToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    $bombAlias = m::mock('alias:' . BombPlanted::class);
    $bombAlias->shouldReceive('broadcast')->once()->with($request, $token);

    IntegrationEvent::determineAndDispatch($request, $token);
});

it('dispatches RoundEnded when round is over', function () {
    $request = m::mock(EventRequest::class);
    $request->shouldReceive('input')->with('added.round.bomb')->andReturn(false);
    $request->shouldReceive('input')->with('round.phase')->andReturn('over');

    $token = CSToken::factory()->create();

    $roundAlias = m::mock('alias:' . RoundEnded::class);
    $roundAlias->shouldReceive('broadcast')->once()->with($request, $token);

    IntegrationEvent::determineAndDispatch($request, $token);
});

it('does nothing when no known event detected', function () {
    $request = m::mock(EventRequest::class);
    $request->shouldReceive('input')->with('added.round.bomb')->andReturn(false);
    $request->shouldReceive('input')->with('round.phase')->andReturn('live');

    $token = CSToken::factory()->create();

    $bombAlias = m::mock('alias:' . BombPlanted::class);
    $bombAlias->shouldNotReceive('broadcast');

    $roundAlias = m::mock('alias:' . RoundEnded::class);
    $roundAlias->shouldNotReceive('broadcast');

    IntegrationEvent::determineAndDispatch($request, $token);
});

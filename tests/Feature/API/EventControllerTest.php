<?php

declare(strict_types=1);

use App\Helpers\IntegrationCache;
use App\Models\Integration;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function validProvider(): array
{
    return [
        'provider' => [
            'name' => 'Counter-Strike: Global Offensive',
        ],
    ];
}

it('validates input for provider.name and auth.token', function () {
    $response = $this->postJson(route('event'));

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['provider.name', 'auth.token']);

    // Wrong provider name should also fail
    $response = $this->postJson(route('event'), [
        'provider' => ['name' => 'Counter-Strike 2'],
        'auth' => ['token' => 'abc'],
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['provider.name']);
});

it('returns 401 when token is invalid', function () {
    $payload = array_replace_recursive(validProvider(), [
        'auth' => ['token' => 'does-not-exist'],
    ]);

    $this->postJson(route('event'), $payload)
        ->assertStatus(401)
        ->assertJson(['message' => 'Invalid token']);
});

it('processes bomb planted payload and broadcasts event', function () {
    $integration = Integration::factory()->create();

    $payload = array_replace_recursive(validProvider(), [
        'auth' => ['token' => $integration->token],
        'added' => ['round' => ['bomb' => true]],
    ]);

    // Ensure empty state first
    IntegrationCache::clearBombPlantedAt($integration);
    expect(IntegrationCache::getBombPlantedAt($integration))->toBeNull();

    $this->postJson(route('event'), $payload)
        ->assertOk()
        ->assertJson(['ok' => true]);

    expect(IntegrationCache::getBombPlantedAt($integration))->not->toBeNull();
});

it('processes round ended payload, broadcasts event, and clears cache', function () {
    $integration = Integration::factory()->create();

    // Prime cache so we can verify it gets cleared
    IntegrationCache::setBombPlantedAt($integration);
    expect(IntegrationCache::getBombPlantedAt($integration))->not->toBeNull();

    $payload = array_replace_recursive(validProvider(), [
        'auth' => ['token' => $integration->token],
        'round' => ['phase' => 'over'],
    ]);

    $this->postJson(route('event'), $payload)
        ->assertOk()
        ->assertJson(['ok' => true]);

    expect(IntegrationCache::getBombPlantedAt($integration))->toBeNull();
});

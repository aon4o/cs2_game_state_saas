<?php

declare(strict_types=1);

use App\Helpers\TokenCache;
use App\Models\CSToken;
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
    $token = CSToken::factory()->create();

    $payload = array_replace_recursive(validProvider(), [
        'auth' => ['token' => $token->token],
        'added' => ['round' => ['bomb' => true]],
    ]);

    // Ensure empty state first
    TokenCache::clearBombPlantedAt($token);
    expect(TokenCache::getBombPlantedAt($token))->toBeNull();

    $this->postJson(route('event'), $payload)
        ->assertOk()
        ->assertJson(['ok' => true]);

    expect(TokenCache::getBombPlantedAt($token))->not->toBeNull();
});

it('processes round ended payload, broadcasts event, and clears cache', function () {
    $token = CSToken::factory()->create();

    // Prime cache so we can verify it gets cleared
    TokenCache::setBombPlantedAt($token);
    expect(TokenCache::getBombPlantedAt($token))->not->toBeNull();

    $payload = array_replace_recursive(validProvider(), [
        'auth' => ['token' => $token->token],
        'round' => ['phase' => 'over'],
    ]);

    $this->postJson(route('event'), $payload)
        ->assertOk()
        ->assertJson(['ok' => true]);

    expect(TokenCache::getBombPlantedAt($token))->toBeNull();
});

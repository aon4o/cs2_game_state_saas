<?php

declare(strict_types=1);

use App\Helpers\TokenCache;
use App\Models\CSToken;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('stores and retrieves bomb planted timestamp for a token', function () {
    $token = CSToken::factory()->create();

    // Ensure clean state
    TokenCache::clearBombPlantedAt($token);
    expect(TokenCache::getBombPlantedAt($token))->toBeNull();

    TokenCache::setBombPlantedAt($token);

    $value = TokenCache::getBombPlantedAt($token);

    expect($value)->not->toBeNull();
    // Should be an ISO 8601 string
    expect(fn () => new DateTimeImmutable($value))->not->toThrow(Exception::class);
});

it('clears the bomb planted timestamp for a token', function () {
    $token = CSToken::factory()->create();

    TokenCache::setBombPlantedAt($token);
    expect(TokenCache::getBombPlantedAt($token))->not->toBeNull();

    TokenCache::clearBombPlantedAt($token);
    expect(TokenCache::getBombPlantedAt($token))->toBeNull();
});

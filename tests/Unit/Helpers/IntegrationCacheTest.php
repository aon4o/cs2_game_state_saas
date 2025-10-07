<?php

declare(strict_types=1);

use App\Helpers\IntegrationCache;
use App\Models\Integration;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('stores and retrieves bomb planted timestamp for a integration', function () {
    $integration = Integration::factory()->create();

    // Ensure clean state
    IntegrationCache::clearBombPlantedAt($integration);
    expect(IntegrationCache::getBombPlantedAt($integration))->toBeNull();

    IntegrationCache::setBombPlantedAt($integration);

    $value = IntegrationCache::getBombPlantedAt($integration);

    expect($value)->not->toBeNull()
        ->and(fn () => new DateTimeImmutable($value))
        ->not->toThrow(Exception::class);
});

it('clears the bomb planted timestamp for a integration', function () {
    $integration = Integration::factory()->create();

    IntegrationCache::setBombPlantedAt($integration);
    expect(IntegrationCache::getBombPlantedAt($integration))->not->toBeNull();

    IntegrationCache::clearBombPlantedAt($integration);
    expect(IntegrationCache::getBombPlantedAt($integration))->toBeNull();
});

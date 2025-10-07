<?php

declare(strict_types=1);

use App\Models\Integration;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

// Guests are redirected for all resource routes
it('redirects guests to login for all Integration routes', function () {
    $integration = Integration::factory()->create();

    $this->get(route('integrations.index'))->assertRedirect(route('login'));
    $this->get(route('integrations.create'))->assertRedirect(route('login'));
    $this->get(route('integrations.show', $integration))->assertRedirect(route('login'));
    $this->get(route('integrations.edit', $integration))->assertRedirect(route('login'));
    $this->post(route('integrations.store'), [])->assertRedirect(route('login'));
    $this->put(route('integrations.update', $integration), [])->assertRedirect(route('login'));
    $this->delete(route('integrations.destroy', $integration))->assertRedirect(route('login'));
});

// Index
it('shows index for authenticated and verified users', function () {
    $user = User::factory()->create();
    $owned = Integration::factory()->count(2)->for($user)->create();

    $this->actingAs($user)
        ->get(route('integrations.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('integrations/Index')
            ->has('integrations', $owned->count()),
        );
});

// Create
it('shows create page for authenticated and verified users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('integrations.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('integrations/Create'),
        );
});

// Show
it('allows owners to view their integration detail', function () {
    $user = User::factory()->create();
    $integration = Integration::factory()->for($user)->create();

    $this->actingAs($user)
        ->get(route('integrations.show', $integration))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('integrations/Show')
            ->where('integration.id', $integration->id),
        );
});

it('forbids viewing a private integration owned by another user', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $integration = Integration::factory()->for($owner)->state(['public' => false])->create();

    $this->actingAs($other)
        ->get(route('integrations.show', $integration))
        ->assertForbidden();
});

it('allows viewing a public integration owned by another user', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $integration = Integration::factory()->for($owner)->state(['public' => true])->create();

    $this->actingAs($other)
        ->get(route('integrations.show', $integration))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('integrations/Show')
            ->where('integration.id', $integration->id),
        );
});

// Edit (no ownership check in controller; owners should access)
it('shows edit page for owners', function () {
    $user = User::factory()->create();
    $integration = Integration::factory()->for($user)->create();

    $this->actingAs($user)
        ->get(route('integrations.edit', $integration))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('integrations/Edit')
            ->where('integration.id', $integration->id),
        );
});

// Store
it('stores a new integration with generated secret and redirects to show', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->post(route('integrations.store'), [
            'name' => 'My integration',
            'public' => true,
        ]);

    $created = Integration::query()->where('user_id', $user->id)->where('name', 'My integration')->first();

    expect($created)->not->toBeNull()
        ->and($created->token)->not->toBeNull()->and(strlen($created->token))->toBe(64)
        ->and($created->public)->toBeTrue();

    $response->assertRedirect(route('integrations.show', $created, absolute: false));
    $response->assertSessionHas('success');
});

it('validates input when storing and does not persist invalid data', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->from(route('integrations.create'))
        ->post(route('integrations.store'), [
            // missing name
            'public' => 'not-a-bool',
        ]);

    $response->assertRedirect(route('integrations.create'));
    $response->assertSessionHasErrors(['name']);
    $this->assertDatabaseCount('integrations', 0);
});

// Update
it('updates an existing integration for the owner and redirects', function () {
    $user = User::factory()->create();
    $integration = Integration::factory()->for($user)->state(['name' => 'Old', 'public' => false])->create();

    $response = $this->actingAs($user)
        ->put(route('integrations.update', $integration), [
            'name' => 'New Name',
            'public' => true,
        ]);

    $integration->refresh();
    expect($integration->name)->toBe('New Name')
        ->and($integration->public)->toBeTrue();

    $response->assertRedirect(route('integrations.show', $integration, absolute: false));
    $response->assertSessionHas('success');
});

it('forbids updating a integration not owned by the user', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $integration = Integration::factory()->for($owner)->create();

    $this->actingAs($other)
        ->put(route('integrations.update', $integration), [
            'name' => 'Hacked',
            'public' => true,
        ])
        ->assertForbidden();
});

// Destroy
it('deletes a integration for the owner and redirects to index', function () {
    $user = User::factory()->create();
    $integration = Integration::factory()->for($user)->create();

    $response = $this->actingAs($user)
        ->delete(route('integrations.destroy', $integration));

    $this->assertModelMissing($integration);
    $response->assertRedirect(route('integrations.index', absolute: false));
    $response->assertSessionHas('success');
});

it('forbids deleting a integration not owned by the user', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $integration = Integration::factory()->for($owner)->create();

    $this->actingAs($other)
        ->delete(route('integrations.destroy', $integration))
        ->assertForbidden();
});

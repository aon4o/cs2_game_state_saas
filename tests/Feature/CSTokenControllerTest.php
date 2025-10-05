<?php

declare(strict_types=1);

use App\Models\CSToken;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

// Guests are redirected for all resource routes
it('redirects guests to login for all CSToken routes', function () {
    $token = CSToken::factory()->create();

    $this->get(route('cs_tokens.index'))->assertRedirect(route('login'));
    $this->get(route('cs_tokens.create'))->assertRedirect(route('login'));
    $this->get(route('cs_tokens.show', $token))->assertRedirect(route('login'));
    $this->get(route('cs_tokens.edit', $token))->assertRedirect(route('login'));
    $this->post(route('cs_tokens.store'), [])->assertRedirect(route('login'));
    $this->put(route('cs_tokens.update', $token), [])->assertRedirect(route('login'));
    $this->delete(route('cs_tokens.destroy', $token))->assertRedirect(route('login'));
});

// Index
it('shows index for authenticated and verified users', function () {
    $user = User::factory()->create();
    $owned = CSToken::factory()->count(2)->for($user)->create();

    $this->actingAs($user)
        ->get(route('cs_tokens.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('cs_tokens/Index')
            ->has('cs_tokens', $owned->count())
        );
});

// Create
it('shows create page for authenticated and verified users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('cs_tokens.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('cs_tokens/Create')
        );
});

// Show
it('allows owners to view their token detail', function () {
    $user = User::factory()->create();
    $token = CSToken::factory()->for($user)->create();

    $this->actingAs($user)
        ->get(route('cs_tokens.show', $token))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('cs_tokens/Show')
            ->where('cs_token.id', $token->id)
        );
});

it('forbids viewing a private token owned by another user', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $token = CSToken::factory()->for($owner)->state(['public' => false])->create();

    $this->actingAs($other)
        ->get(route('cs_tokens.show', $token))
        ->assertForbidden();
});

it('allows viewing a public token owned by another user', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $token = CSToken::factory()->for($owner)->state(['public' => true])->create();

    $this->actingAs($other)
        ->get(route('cs_tokens.show', $token))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('cs_tokens/Show')
            ->where('cs_token.id', $token->id)
        );
});

// Edit (no ownership check in controller; owners should access)
it('shows edit page for owners', function () {
    $user = User::factory()->create();
    $token = CSToken::factory()->for($user)->create();

    $this->actingAs($user)
        ->get(route('cs_tokens.edit', $token))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('cs_tokens/Edit')
            ->where('cs_token.id', $token->id)
        );
});

// Store
it('stores a new token with generated secret and redirects to show', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->post(route('cs_tokens.store'), [
            'name' => 'My Token',
            'public' => true,
        ]);

    $created = CSToken::query()->where('user_id', $user->id)->where('name', 'My Token')->first();

    expect($created)->not->toBeNull();
    expect($created->token)->not->toBeNull()->and(strlen($created->token))->toBe(64);
    expect($created->public)->toBeTrue();

    $response->assertRedirect(route('cs_tokens.show', $created, absolute: false));
    $response->assertSessionHas('success');
});

it('validates input when storing and does not persist invalid data', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->from(route('cs_tokens.create'))
        ->post(route('cs_tokens.store'), [
            // missing name
            'public' => 'not-a-bool',
        ]);

    $response->assertRedirect(route('cs_tokens.create'));
    $response->assertSessionHasErrors(['name', 'public']);
    $this->assertDatabaseCount('cs_tokens', 0);
});

// Update
it('updates an existing token for the owner and redirects', function () {
    $user = User::factory()->create();
    $token = CSToken::factory()->for($user)->state(['name' => 'Old', 'public' => false])->create();

    $response = $this->actingAs($user)
        ->put(route('cs_tokens.update', $token), [
            'name' => 'New Name',
            'public' => true,
        ]);

    $token->refresh();
    expect($token->name)->toBe('New Name');
    expect($token->public)->toBeTrue();

    $response->assertRedirect(route('cs_tokens.show', $token, absolute: false));
    $response->assertSessionHas('success');
});

it('forbids updating a token not owned by the user', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $token = CSToken::factory()->for($owner)->create();

    $this->actingAs($other)
        ->put(route('cs_tokens.update', $token), [
            'name' => 'Hacked',
            'public' => true,
        ])
        ->assertForbidden();
});

// Destroy
it('deletes a token for the owner and redirects to index', function () {
    $user = User::factory()->create();
    $token = CSToken::factory()->for($user)->create();

    $response = $this->actingAs($user)
        ->delete(route('cs_tokens.destroy', $token));

    $this->assertModelMissing($token);
    $response->assertRedirect(route('cs_tokens.index', absolute: false));
    $response->assertSessionHas('success');
});

it('forbids deleting a token not owned by the user', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $token = CSToken::factory()->for($owner)->create();

    $this->actingAs($other)
        ->delete(route('cs_tokens.destroy', $token))
        ->assertForbidden();
});

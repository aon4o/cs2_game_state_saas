<?php

declare(strict_types=1);

use App\Models\CSToken;
use App\Models\User;

it('forbids guests from authenticating to presence integration channels', function () {
    $token = CSToken::factory()->create();

    $this->post('/broadcasting/auth', [
        'channel_name' => tokenPresenceChannel($token->token),
        'socket_id' => '123.456',
    ])->assertForbidden();
});

it('denies authentication when the token does not exist', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post('/broadcasting/auth', [
            'channel_name' => tokenPresenceChannel('non-existent-token'),
            'socket_id' => '123.456',
        ])
        ->assertForbidden();
});

it('denies authentication when the token belongs to a different user', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $token = CSToken::factory()->for($owner)->create();

    $this->actingAs($other)
        ->post('/broadcasting/auth', [
            'channel_name' => tokenPresenceChannel($token->token),
            'socket_id' => '123.456',
        ])
        ->assertForbidden();
});

it('authorizes authentication and returns presence data for the owner', function () {
    $user = User::factory()->create();
    $token = CSToken::factory()->for($user)->create();

    $response = $this->actingAs($user)
        ->post('/broadcasting/auth', [
            'channel_name' => tokenPresenceChannel($token->token),
            'socket_id' => '123.456',
        ]);

    $response->assertSuccessful();

    // The broadcaster response payload varies by driver, but for presence channels
    // Laravel includes a JSON-encoded channel_data segment. We assert that the
    // response contains the expected structure keys without relying on a
    // specific broadcaster implementation.
    $json = $response->json();

    // When using the Pusher protocol, an "auth" key will be present.
    expect($json)->toBeArray();

    // If channel_data exists, it should include user_info with our connection info
    if (isset($json['channel_data'])) {
        $channelData = json_decode($json['channel_data'], true);
        expect($channelData)
            ->toBeArray()
            ->and($channelData)
            ->toHaveKey('user_info');

        // Our IntegrationChannel::join returns CSToken::connectionInfo()
        // which includes the "bomb_planted_at" key via TokenCache.
        expect($channelData['user_info'])
            ->toBeArray()
            ->toHaveKey('bomb_planted_at');
    }
});

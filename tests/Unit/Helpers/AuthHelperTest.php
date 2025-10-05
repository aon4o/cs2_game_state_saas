<?php

declare(strict_types=1);

use App\Helpers\AuthHelper;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;

uses(RefreshDatabase::class);

it('registers a user and dispatches Registered event', function () {
    Event::fake();

    $user = AuthHelper::register(
        name: 'Jane Doe',
        username: 'jane',
        email: 'jane@example.com',
        password: 'secret',
    );

    expect($user)->toBeInstanceOf(User::class)
        ->and($user->name)->toBe('Jane Doe')
        ->and($user->username)->toBe('jane')
        ->and($user->email)->toBe('jane@example.com');

    Event::assertDispatched(Registered::class, fn (Registered $event) => $event->user->is($user));
});

it('logs in the user and redirects to dashboard', function () {
    $user = User::factory()->create();

    $response = AuthHelper::login($user);

    expect(auth()->check())->toBeTrue()
        ->and(auth()->id())->toBe($user->id)
        ->and($response->isRedirect())->toBeTrue()
        ->and($response->getTargetUrl())->toBe(route('dashboard'));

});

it('logs out the user and redirects to home', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $response = AuthHelper::logout();

    expect(auth()->check())->toBeFalse()
        ->and($response->isRedirect())->toBeTrue()
        ->and($response->getTargetUrl())->toBe(route('home'));

})->todo();

<?php

use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Mockery\MockInterface;

test('social redirect route redirects to oauth provider for supported drivers', function () {
    $response = $this->get(route('social.redirect', 'google'));
    $response->assertStatus(302);
});

test('social redirect route blocks unsupported providers', function () {
    $response = $this->get(route('social.redirect', 'unsupported'));
    $response->assertRedirect(route('login'));
    $response->assertSessionHas('error');
});

test('social callback handles mock provider user creation and authentication', function () {
    $abstractUser = Mockery::mock(\Laravel\Socialite\Two\User::class);
    $abstractUser->shouldReceive('getId')->andReturn('123456789');
    $abstractUser->shouldReceive('getName')->andReturn('Social Customer');
    $abstractUser->shouldReceive('getNickname')->andReturn('socialcust');
    $abstractUser->shouldReceive('getEmail')->andReturn('social@example.com');
    $abstractUser->shouldReceive('getAvatar')->andReturn('https://example.com/avatar.jpg');

    $provider = Mockery::mock(\Laravel\Socialite\Two\GoogleProvider::class);
    $provider->shouldReceive('user')->andReturn($abstractUser);

    Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

    $response = $this->get(route('social.callback', 'google'));

    $response->assertRedirect(route('home'));
    $this->assertAuthenticated();

    $user = User::where('email', 'social@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->provider_name)->toBe('google');
    expect($user->provider_id)->toBe('123456789');
    expect($user->hasRole('Customer'))->toBeTrue();
});

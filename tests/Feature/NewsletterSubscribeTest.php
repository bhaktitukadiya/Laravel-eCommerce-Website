<?php

use App\Models\Subscriber;

test('new user can subscribe to newsletter and receives success response', function () {
    $response = $this->postJson(route('newsletter.subscribe'), [
        'email' => 'newsubscriber@example.com',
    ]);

    $response->assertStatus(200);
    $response->assertJson([
        'status' => 'success',
    ]);

    expect(Subscriber::where('email', 'newsubscriber@example.com')->exists())->toBeTrue();
});

test('existing active subscriber receives info response message', function () {
    Subscriber::create([
        'email' => 'existing@example.com',
        'status' => true,
        'subscribed_at' => now(),
    ]);

    $response = $this->postJson(route('newsletter.subscribe'), [
        'email' => 'existing@example.com',
    ]);

    $response->assertStatus(200);
    $response->assertJson([
        'status' => 'info',
    ]);
});

test('invalid email returns validation error response', function () {
    $response = $this->postJson(route('newsletter.subscribe'), [
        'email' => 'not-a-valid-email',
    ]);

    $response->assertStatus(422);
    $response->assertJson([
        'status' => 'error',
    ]);
});

<?php

use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

test('frontend user can subscribe to newsletter', function () {
    $response = $this->post(route('newsletter.subscribe'), [
        'email' => 'newsubscriber@example.com',
    ]);

    $response->assertSessionHas('success');
    $this->assertDatabaseHas('subscribers', [
        'email' => 'newsubscriber@example.com',
        'status' => true,
    ]);
});

test('admin with subscriber view permission can view subscribers list', function () {
    Permission::firstOrCreate(['name' => 'subscriber.view', 'guard_name' => 'web']);
    $role = Role::firstOrCreate(['name' => 'Admin']);
    $role->givePermissionTo('subscriber.view');

    $admin = User::factory()->create();
    $admin->assignRole($role);

    Subscriber::create(['email' => 'testsub@example.com', 'status' => true]);

    $response = $this->actingAs($admin)->get(route('admin.subscribers.index'));

    $response->assertStatus(200);
    $response->assertSee('testsub@example.com');
});

test('admin can toggle subscriber active status', function () {
    Permission::firstOrCreate(['name' => 'subscriber.edit', 'guard_name' => 'web']);
    $role = Role::firstOrCreate(['name' => 'Admin']);
    $role->givePermissionTo('subscriber.edit');

    $admin = User::factory()->create();
    $admin->assignRole($role);

    $subscriber = Subscriber::create(['email' => 'activesub@example.com', 'status' => true]);

    $response = $this->actingAs($admin)->patch(route('admin.subscribers.toggle-status', $subscriber->id));

    $response->assertSessionHas('success');
    expect($subscriber->fresh()->status)->toBeFalse();
});

test('admin with subscriber create permission can send email campaign', function () {
    Mail::fake();

    Permission::firstOrCreate(['name' => 'subscriber.create', 'guard_name' => 'web']);
    $role = Role::firstOrCreate(['name' => 'Admin']);
    $role->givePermissionTo('subscriber.create');

    $admin = User::factory()->create();
    $admin->assignRole($role);

    Subscriber::create(['email' => 'recipient@example.com', 'status' => true]);

    $response = $this->actingAs($admin)->post(route('admin.subscribers.send-mail.submit'), [
        'recipient_type' => 'all',
        'subject' => 'Summer Mega Discount',
        'message' => 'Get up to 50% off this weekend!',
    ]);

    $response->assertSessionHas('success');
    Mail::assertSent(\App\Mail\NewsletterMail::class);
});

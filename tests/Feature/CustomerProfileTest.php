<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

test('authenticated customer can view profile settings page', function () {
    $role = Role::firstOrCreate(['name' => 'Customer']);
    $user = User::factory()->create([
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => Hash::make('Secret12345!'),
    ]);
    $user->assignRole($role);

    $response = $this->actingAs($user)->get(route('customer.profile'));
    $response->assertStatus(200);
    $response->assertSee('Profile Details');
    $response->assertSee('Modify Password');
    $response->assertSee('Jane Doe');
});

test('customer can update profile details', function () {
    $role = Role::firstOrCreate(['name' => 'Customer']);
    $user = User::factory()->create([
        'name' => 'Original Name',
        'email' => 'original@example.com',
        'phone' => '1234567890',
        'password' => Hash::make('Secret12345!'),
    ]);
    $user->assignRole($role);

    $response = $this->actingAs($user)->put(route('customer.profile.update'), [
        'name' => 'Updated Name',
        'email' => 'updated@example.com',
        'phone' => '9876543210',
    ]);

    $response->assertSessionHas('success');

    $user->refresh();
    expect($user->name)->toBe('Updated Name');
    expect($user->email)->toBe('updated@example.com');
    expect($user->phone)->toBe('9876543210');
});

test('customer can update password by verifying current old password', function () {
    $role = Role::firstOrCreate(['name' => 'Customer']);
    $user = User::factory()->create([
        'password' => Hash::make('OldPassword123!'),
    ]);
    $user->assignRole($role);

    $response = $this->actingAs($user)->put(route('customer.profile.password'), [
        'current_password' => 'OldPassword123!',
        'password' => 'NewSecurePassword123!',
        'password_confirmation' => 'NewSecurePassword123!',
    ]);

    $response->assertSessionHas('password_success');

    $user->refresh();
    expect(Hash::check('NewSecurePassword123!', $user->password))->toBeTrue();
});

test('customer cannot update password with incorrect current old password', function () {
    $role = Role::firstOrCreate(['name' => 'Customer']);
    $user = User::factory()->create([
        'password' => Hash::make('RealPassword123!'),
    ]);
    $user->assignRole($role);

    $response = $this->actingAs($user)->put(route('customer.profile.password'), [
        'current_password' => 'WrongPassword123!',
        'password' => 'NewSecurePassword123!',
        'password_confirmation' => 'NewSecurePassword123!',
    ]);

    $response->assertSessionHasErrors('current_password');

    $user->refresh();
    expect(Hash::check('RealPassword123!', $user->password))->toBeTrue();
});

<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

test('admin can access dedicated admin profile page', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $adminUser = User::factory()->create(['name' => 'Super Administrator']);
    $adminUser->assignRole($adminRole);

    $response = $this->actingAs($adminUser)->get(route('admin.profile.index'));

    $response->assertStatus(200);
    $response->assertSee('Super Administrator');
    $response->assertSee('Profile Information');
    $response->assertSee('Update Password');
});

test('admin can update profile details', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $adminUser = User::factory()->create();
    $adminUser->assignRole($adminRole);

    $response = $this->actingAs($adminUser)->put(route('admin.profile.update'), [
        'name' => 'Updated Admin Name',
        'email' => 'updatedadmin@example.com',
        'phone' => '+1 555-9999',
    ]);

    $response->assertSessionHas('success');
    expect($adminUser->fresh()->name)->toBe('Updated Admin Name');
    expect($adminUser->fresh()->email)->toBe('updatedadmin@example.com');
    expect($adminUser->fresh()->phone)->toBe('+1 555-9999');
});

test('admin can update password', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $adminUser = User::factory()->create([
        'password' => Hash::make('oldpassword'),
    ]);
    $adminUser->assignRole($adminRole);

    $response = $this->actingAs($adminUser)->put(route('admin.profile.password'), [
        'current_password' => 'oldpassword',
        'password' => 'newsecurepassword',
        'password_confirmation' => 'newsecurepassword',
    ]);

    $response->assertSessionHas('success');
    expect(Hash::check('newsecurepassword', $adminUser->fresh()->password))->toBeTrue();
});

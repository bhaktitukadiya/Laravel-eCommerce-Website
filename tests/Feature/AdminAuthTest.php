<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

test('guest can view dedicated admin login page', function () {
    $response = $this->get(route('admin.login'));

    $response->assertStatus(200);
    $response->assertSee('Admin Login');
    $response->assertSee('tukadiyabhakti233@gmail.com');
});

test('admin user can authenticate via admin login', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $admin = User::factory()->create([
        'email' => 'superadmin@example.com',
        'password' => bcrypt('password'),
    ]);
    $admin->assignRole($adminRole);

    $response = $this->post(route('admin.login.store'), [
        'email' => 'superadmin@example.com',
        'password' => 'password',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($admin);
});

test('customer account is denied access via admin login', function () {
    $customerRole = Role::firstOrCreate(['name' => 'Customer']);
    $customer = User::factory()->create([
        'email' => 'normalcustomer@example.com',
        'password' => bcrypt('password'),
    ]);
    $customer->assignRole($customerRole);

    $response = $this->post(route('admin.login.store'), [
        'email' => 'normalcustomer@example.com',
        'password' => 'password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('unauthenticated request to admin dashboard redirects to admin login', function () {
    $response = $this->get(route('dashboard'));

    $response->assertRedirect(route('admin.login'));
});

test('admin logout redirects directly to admin login page', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    $response = $this->actingAs($admin)->post(route('admin.logout'));

    $response->assertRedirect(route('admin.login'));
    $this->assertGuest();
});

test('logged in customer cannot access admin dashboard or any admin pages', function () {
    $customerRole = Role::firstOrCreate(['name' => 'Customer']);
    $customer = User::factory()->create();
    $customer->assignRole($customerRole);

    $response = $this->actingAs($customer)->get(route('dashboard'));

    $response->assertRedirect(route('customer.dashboard'));
    $response->assertSessionHas('error');
});

test('user without any role assigned cannot access admin dashboard or any admin pages', function () {
    $userWithoutRole = User::factory()->create([
        'role' => null,
    ]);

    $response = $this->actingAs($userWithoutRole)->get(route('dashboard'));

    $response->assertRedirect(route('customer.dashboard'));
    $response->assertSessionHas('error');
});


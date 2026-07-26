<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

test('customer can access customer dashboard without email verification', function () {
    $customerRole = Role::firstOrCreate(['name' => 'Customer', 'guard_name' => 'web']);
    $user = User::factory()->unverified()->create();
    $user->assignRole($customerRole);

    $response = $this->actingAs($user)->get('/customer/dashboard');

    $response->assertStatus(200);
});

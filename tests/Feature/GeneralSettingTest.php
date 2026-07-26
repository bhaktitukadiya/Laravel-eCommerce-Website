<?php

use App\Models\SiteSetting;
use App\Models\User;
use Spatie\Permission\Models\Role;

test('admin can access and update general store settings', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $adminUser = User::factory()->create();
    $adminUser->assignRole($adminRole);

    $response = $this->actingAs($adminUser)->post(route('admin.settings.general.update'), [
        'site_name' => 'Global Mega Mart',
        'site_email' => 'contact@globalmegamart.com',
        'site_phone' => '+1 800 999 8888',
        'site_address' => '777 Commerce St, Commerce City',
        'currency_symbol' => '₹',
        'maintenance_mode' => '0',
    ]);

    $response->assertSessionHas('success');
    expect(SiteSetting::get('site_name'))->toBe('Global Mega Mart');
    expect(SiteSetting::get('site_email'))->toBe('contact@globalmegamart.com');
    expect(SiteSetting::get('currency_symbol'))->toBe('₹');
});

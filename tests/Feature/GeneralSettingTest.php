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
        'footer_text' => '© 2026 Custom Store Rights Reserved.',
        'facebook_url' => 'https://facebook.com/megamart',
        'instagram_url' => 'https://instagram.com/megamart',
    ]);

    $response->assertSessionHas('success');
    expect(SiteSetting::get('site_name'))->toBe('Global Mega Mart');
    expect(SiteSetting::get('site_email'))->toBe('contact@globalmegamart.com');
    expect(SiteSetting::get('currency_symbol'))->toBe('₹');
    expect(SiteSetting::get('footer_text'))->toBe('© 2026 Custom Store Rights Reserved.');
    expect(SiteSetting::get('facebook_url'))->toBe('https://facebook.com/megamart');
    expect(SiteSetting::get('instagram_url'))->toBe('https://instagram.com/megamart');

    $viewResponse = $this->actingAs($adminUser)->get(route('admin.settings.general.index'));
    $viewResponse->assertSee('Custom Store Rights Reserved.');
});

test('admin can upload website favicon in general settings', function () {
    \Illuminate\Support\Facades\Storage::fake('public');

    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $adminUser = User::factory()->create();
    $adminUser->assignRole($adminRole);

    $file = \Illuminate\Http\UploadedFile::fake()->image('favicon.png', 64, 64);

    $response = $this->actingAs($adminUser)->post(route('admin.settings.general.update'), [
        'site_name' => 'Iconic Store',
        'site_email' => 'icon@example.com',
        'currency_symbol' => '$',
        'maintenance_mode' => '0',
        'site_favicon' => $file,
    ]);

    $response->assertSessionHas('success');
    expect(SiteSetting::get('site_favicon'))->not()->toBeNull();
    \Illuminate\Support\Facades\Storage::disk('public')->assertExists(SiteSetting::get('site_favicon'));
});

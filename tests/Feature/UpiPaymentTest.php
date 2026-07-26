<?php

use App\Models\Order;
use App\Models\SiteSetting;
use App\Models\User;
use Spatie\Permission\Models\Role;

test('upi qr payment screen renders with dynamic upi intent url', function () {
    SiteSetting::set('upi_id', 'testmerchant@upi');
    SiteSetting::set('upi_merchant_name', 'Test Superstore');

    $order = Order::create([
        'order_number' => 'ORD-UPI-001',
        'subtotal' => 150.00,
        'grand_total' => 150.00,
        'payment_method' => 'cod',
        'payment_status' => 'pending',
        'order_status' => 'pending',
        'shipping_name' => 'John Doe',
        'shipping_email' => 'john@example.com',
        'shipping_phone' => '9876543210',
        'shipping_address' => '123 Street',
        'shipping_city' => 'Mumbai',
    ]);

    $response = $this->get(route('payment.upi.show', $order->id));

    $response->assertStatus(200);
    $response->assertSee('testmerchant@upi');
    $response->assertSee('150.00');
});

test('customer can submit 12 digit upi utr reference id', function () {
    $order = Order::create([
        'order_number' => 'ORD-UPI-002',
        'subtotal' => 500.00,
        'grand_total' => 500.00,
        'payment_method' => 'cod',
        'payment_status' => 'pending',
        'order_status' => 'pending',
        'shipping_name' => 'Jane Smith',
        'shipping_email' => 'jane@example.com',
        'shipping_phone' => '9876543211',
        'shipping_address' => '456 Avenue',
        'shipping_city' => 'Delhi',
    ]);

    $utrNumber = '320491827491';

    $response = $this->post(route('payment.upi.confirm', $order->id), [
        'upi_utr' => $utrNumber,
    ]);

    $response->assertSessionHas('success');
    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'payment_method' => 'upi_qr',
        'transaction_id' => $utrNumber,
        'upi_utr' => $utrNumber,
        'payment_status' => 'pending',
    ]);
});

test('admin can update upi payment gateway settings', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $adminUser = User::factory()->create();
    $adminUser->assignRole($adminRole);

    $response = $this->actingAs($adminUser)->post(route('admin.settings.payment.update'), [
        'upi_id' => 'mybrand@okaxis',
        'upi_merchant_name' => 'My Brand Store',
        'upi_instructions' => 'Scan QR Code and pay via UPI app.',
        'upi_qr_enabled' => '1',
    ]);

    $response->assertSessionHas('success');
    expect(SiteSetting::get('upi_id'))->toBe('mybrand@okaxis');
    expect(SiteSetting::get('upi_merchant_name'))->toBe('My Brand Store');
});

<?php

use App\Models\Order;
use App\Models\User;

test('checkout page loads successfully', function () {
    $response = $this->get(route('checkout.index'));
    $response->assertStatus(200);
    $response->assertSee('Checkout');
    $response->assertSee('UPI QR Code Payment');
});

test('checkout with upi qr payment method redirects to upi payment screen', function () {
    $response = $this->post(route('checkout.process'), [
        'shipping_name' => 'Alice Martin',
        'shipping_email' => 'alice@example.com',
        'shipping_phone' => '9876543210',
        'shipping_address' => '789 Main Rd',
        'shipping_city' => 'Bangalore',
        'payment_method' => 'upi_qr',
    ]);

    $order = Order::where('shipping_email', 'alice@example.com')->first();
    expect($order)->not->toBeNull();
    expect($order->payment_method)->toBe('upi_qr');

    $response->assertRedirect(route('payment.upi.show', $order->id));
});

test('checkout with cod payment method redirects to success page', function () {
    $response = $this->post(route('checkout.process'), [
        'shipping_name' => 'Bob Builder',
        'shipping_email' => 'bob@example.com',
        'shipping_phone' => '9876543211',
        'shipping_address' => '321 Work St',
        'shipping_city' => 'Pune',
        'payment_method' => 'cod',
    ]);

    $order = Order::where('shipping_email', 'bob@example.com')->first();
    expect($order)->not->toBeNull();
    expect($order->payment_method)->toBe('cod');

    $response->assertRedirect(route('checkout.success', $order->id));
});

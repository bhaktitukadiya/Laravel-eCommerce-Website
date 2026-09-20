<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;

test('admin can view and update razorpay payment settings', function () {
    $admin = User::factory()->create();
    try {
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);
        $admin->assignRole('admin');
    } catch (\Throwable $e) {
        // Continue
    }

    $response = $this->actingAs($admin)->get(route('admin.settings.payment'));
    $response->assertStatus(200);
    $response->assertSee('Razorpay Payment Gateway');

    $updateResponse = $this->actingAs($admin)->post(route('admin.settings.payment.update'), [
        'razorpay_status'      => '1',
        'razorpay_key_id'      => 'rzp_test_SecretKey123',
        'razorpay_key_secret'  => 'TestSecretKey456',
        'razorpay_currency'    => 'INR',
        'razorpay_theme_color' => '#111827',
        'upi_qr_enabled'       => '1',
        'upi_id'               => 'merchant@upi',
        'upi_merchant_name'    => 'The Hanger Store',
        'upi_instructions'     => 'Scan QR Code to pay.',
    ]);

    $updateResponse->assertSessionHas('success');
    expect(SiteSetting::get('razorpay_key_id'))->toBe('rzp_test_SecretKey123');
    expect(SiteSetting::get('razorpay_status'))->toBe('1');
});

test('order placed with razorpay redirects to razorpay checkout page', function () {
    $user = User::factory()->create();

    $cat = Category::create(['name' => 'Fashion Rzp', 'slug' => 'fashion-rzp-' . uniqid(), 'status' => true]);
    $brand = Brand::create(['name' => 'Brand Rzp', 'slug' => 'brand-rzp-' . uniqid(), 'status' => true]);

    $product = Product::create([
        'name' => 'Razorpay Test Jacket',
        'slug' => 'razorpay-test-jacket-' . uniqid(),
        'sku' => 'SKU-' . uniqid(),
        'category_id' => $cat->id,
        'brand_id' => $brand->id,
        'price' => 199,
        'quantity' => 10,
        'status' => true,
    ]);

    // Add to cart
    $this->actingAs($user)->post(route('cart.add', $product->id), ['quantity' => 1]);

    // Process checkout with razorpay
    $checkoutResponse = $this->actingAs($user)->post(route('checkout.process'), [
        'shipping_name'    => 'Ramesh Patel',
        'shipping_email'   => 'ramesh@example.com',
        'shipping_phone'   => '9876543210',
        'shipping_address' => '456 Diamond Avenue',
        'shipping_city'    => 'Surat',
        'shipping_state'   => 'Gujarat',
        'shipping_zip'     => '395006',
        'shipping_country' => 'India',
        'payment_method'   => 'razorpay',
    ]);

    $order = Order::where('shipping_email', 'ramesh@example.com')->latest()->first();
    expect($order)->not->toBeNull();
    expect($order->payment_method)->toBe('razorpay');

    $checkoutResponse->assertRedirect(route('payment.razorpay.show', $order->id));

    // View razorpay page
    $rzpPage = $this->actingAs($user)->get(route('payment.razorpay.show', $order->id));
    $rzpPage->assertStatus(200);
    $rzpPage->assertSee('Razorpay Secure Checkout');
});

test('razorpay callback verifies payment and marks order as paid', function () {
    $user = User::factory()->create();

    $order = Order::create([
        'order_number'    => 'ORD-RZP-' . uniqid(),
        'user_id'         => $user->id,
        'subtotal'        => 250,
        'shipping_cost'   => 0,
        'grand_total'     => 250,
        'payment_method'  => 'razorpay',
        'payment_status'  => 'pending',
        'order_status'    => 'pending',
        'shipping_name'   => 'Ramesh Patel',
        'shipping_email'  => 'ramesh@example.com',
        'shipping_phone'  => '9876543210',
        'shipping_address'=> '456 Diamond Avenue',
        'shipping_city'   => 'Surat',
    ]);

    $response = $this->actingAs($user)->post(route('payment.razorpay.callback', $order->id), [
        'razorpay_payment_id' => 'pay_RzpSuccess123456',
        'razorpay_order_id'   => '',
        'razorpay_signature'  => '',
    ]);

    $response->assertRedirect(route('checkout.success', $order->id));
    $response->assertSessionHas('success');

    $order->refresh();
    expect($order->payment_status)->toBe('paid');
    expect($order->order_status)->toBe('processing');
    expect($order->transaction_id)->toBe('pay_RzpSuccess123456');
});

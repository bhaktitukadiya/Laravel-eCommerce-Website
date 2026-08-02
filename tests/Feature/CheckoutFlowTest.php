<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Support\Str;

test('checkout page loads successfully with items in cart', function () {
    $category = Category::create(['name' => 'General Cat', 'slug' => 'gen-cat-1', 'status' => true]);
    $product = Product::create([
        'name' => 'Sample Item',
        'slug' => 'sample-item-' . Str::random(4),
        'sku' => 'SKU-' . Str::random(4),
        'category_id' => $category->id,
        'price' => 150,
        'quantity' => 10,
        'status' => true,
    ]);

    $cart = CartService::getCart();
    $cart->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => $product->price,
    ]);

    $response = $this->get(route('checkout.index'));
    $response->assertStatus(200);
    $response->assertSee('Checkout');
    $response->assertSee('UPI QR Code Payment');
});

test('checkout with upi qr payment method redirects to upi payment screen', function () {
    $category = Category::create(['name' => 'General Cat 2', 'slug' => 'gen-cat-2', 'status' => true]);
    $product = Product::create([
        'name' => 'Sample Item 2',
        'slug' => 'sample-item-2-' . Str::random(4),
        'sku' => 'SKU-2-' . Str::random(4),
        'category_id' => $category->id,
        'price' => 200,
        'quantity' => 10,
        'status' => true,
    ]);

    $cart = CartService::getCart();
    $cart->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => $product->price,
    ]);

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
    $category = Category::create(['name' => 'General Cat 3', 'slug' => 'gen-cat-3', 'status' => true]);
    $product = Product::create([
        'name' => 'Sample Item 3',
        'slug' => 'sample-item-3-' . Str::random(4),
        'sku' => 'SKU-3-' . Str::random(4),
        'category_id' => $category->id,
        'price' => 300,
        'quantity' => 10,
        'status' => true,
    ]);

    $cart = CartService::getCart();
    $cart->items()->create([
        'product_id' => $product->id,
        'quantity' => 1,
        'price' => $product->price,
    ]);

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

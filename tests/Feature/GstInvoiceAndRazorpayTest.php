<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;

test('authenticated user can view and print GST tax invoice for their order', function () {
    $user = User::factory()->create();

    $cat = Category::create(['name' => 'Clothing', 'slug' => 'clothing-' . uniqid(), 'status' => true]);
    $brand = Brand::create(['name' => 'Fashion', 'slug' => 'fashion-' . uniqid(), 'status' => true]);

    $product = Product::create([
        'name' => 'Premium Formal Shirt',
        'slug' => 'premium-formal-shirt-' . uniqid(),
        'sku' => 'SHIRT-001',
        'category_id' => $cat->id,
        'brand_id' => $brand->id,
        'price' => 1180,
        'quantity' => 20,
        'status' => true,
    ]);

    $order = Order::create([
        'order_number'    => 'ORD-GST-' . uniqid(),
        'user_id'         => $user->id,
        'subtotal'        => 1180,
        'shipping_cost'   => 0,
        'grand_total'     => 1180,
        'payment_method'  => 'razorpay',
        'payment_status'  => 'paid',
        'order_status'    => 'delivered',
        'shipping_name'   => 'Ramesh Patel',
        'shipping_email'  => $user->email,
        'shipping_phone'  => '9876543210',
        'shipping_address'=> '456 Diamond Avenue',
        'shipping_city'   => 'Surat',
        'shipping_state'  => 'Gujarat',
        'shipping_zip'    => '395006',
        'shipping_country'=> 'India',
        'transaction_id'  => 'pay_Rzp123456789',
    ]);

    OrderItem::create([
        'order_id'     => $order->id,
        'product_id'   => $product->id,
        'product_name' => $product->name,
        'price'        => 1180,
        'quantity'     => 1,
        'total'        => 1180,
    ]);

    // Test invoice route
    $response = $this->actingAs($user)->get(route('customer.orders.invoice', $order->id));
    $response->assertStatus(200);
    $response->assertSee('TAX INVOICE');
    $response->assertSee('GSTIN:');
    $response->assertSee('Premium Formal Shirt');
    $response->assertSee('CGST');
    $response->assertSee('SGST');
    $response->assertSee('pay_Rzp123456789');
});

test('interstate order calculates IGST correctly on tax invoice', function () {
    $user = User::factory()->create();

    $cat = Category::create(['name' => 'Shoes', 'slug' => 'shoes-' . uniqid(), 'status' => true]);
    $brand = Brand::create(['name' => 'Brand Shoes', 'slug' => 'brand-shoes-' . uniqid(), 'status' => true]);

    $product = Product::create([
        'name' => 'Leather Boots',
        'slug' => 'leather-boots-' . uniqid(),
        'sku' => 'BOOTS-001',
        'category_id' => $cat->id,
        'brand_id' => $brand->id,
        'price' => 2000,
        'quantity' => 10,
        'status' => true,
    ]);

    $order = Order::create([
        'order_number'    => 'ORD-IGST-' . uniqid(),
        'user_id'         => $user->id,
        'subtotal'        => 2000,
        'shipping_cost'   => 0,
        'grand_total'     => 2000,
        'payment_method'  => 'razorpay',
        'payment_status'  => 'paid',
        'order_status'    => 'processing',
        'shipping_name'   => 'Pooja Sharma',
        'shipping_email'  => $user->email,
        'shipping_phone'  => '9876543211',
        'shipping_address'=> '789 Connaught Place',
        'shipping_city'   => 'New Delhi',
        'shipping_state'  => 'Delhi', // Different state from Gujarat -> IGST
        'shipping_zip'    => '110001',
        'shipping_country'=> 'India',
    ]);

    OrderItem::create([
        'order_id'     => $order->id,
        'product_id'   => $product->id,
        'product_name' => $product->name,
        'price'        => 2000,
        'quantity'     => 1,
        'total'        => 2000,
    ]);

    $response = $this->actingAs($user)->get(route('orders.invoice', $order->id));
    $response->assertStatus(200);
    $response->assertSee('Integrated GST (IGST)');
});

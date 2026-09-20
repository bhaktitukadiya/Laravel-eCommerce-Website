<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;

test('customer can view product rating button for delivered orders', function () {
    $user = User::factory()->create();

    $cat = Category::create(['name' => 'Fashion Items', 'slug' => 'fashion-items-' . uniqid(), 'status' => true]);
    $brand = Brand::create(['name' => 'Brand Test', 'slug' => 'brand-test-' . uniqid(), 'status' => true]);

    $product = Product::create([
        'name' => 'Delivered Denim Jacket',
        'slug' => 'delivered-denim-jacket-' . uniqid(),
        'sku' => 'SKU-' . uniqid(),
        'category_id' => $cat->id,
        'brand_id' => $brand->id,
        'price' => 120,
        'quantity' => 10,
        'status' => true,
    ]);

    $order = Order::create([
        'order_number'    => 'ORD-DELIV-' . uniqid(),
        'user_id'         => $user->id,
        'subtotal'        => 120,
        'shipping_cost'   => 0,
        'grand_total'     => 120,
        'payment_method'  => 'cod',
        'payment_status'  => 'paid',
        'order_status'    => 'delivered',
        'shipping_name'   => 'Test Customer',
        'shipping_email'  => $user->email,
        'shipping_phone'  => '1234567890',
        'shipping_address'=> '123 Main St',
        'shipping_city'   => 'New York',
    ]);

    OrderItem::create([
        'order_id'     => $order->id,
        'product_id'   => $product->id,
        'product_name' => $product->name,
        'price'        => $product->price,
        'quantity'     => 1,
        'total'        => 120,
    ]);

    $response = $this->actingAs($user)->get(route('customer.orders'));

    $response->assertStatus(200);
    $response->assertSee('Delivered Denim Jacket');
    $response->assertSee('Rate & Review');
});

test('product page opens successfully using product slug', function () {
    $cat = Category::create(['name' => 'Fashion 4', 'slug' => 'fashion-4-' . uniqid(), 'status' => true]);
    $brand = Brand::create(['name' => 'Brand 4', 'slug' => 'brand-4-' . uniqid(), 'status' => true]);

    $product = Product::create([
        'name' => 'Voluptas Deserunt Product',
        'slug' => 'voluptas-deserunt-quis-error-406-828',
        'sku' => 'SKU-' . uniqid(),
        'category_id' => $cat->id,
        'brand_id' => $brand->id,
        'price' => 503,
        'quantity' => 10,
        'status' => true,
    ]);

    $response = $this->get('/products/' . $product->slug);
    $response->assertStatus(200);
    $response->assertSee('Voluptas Deserunt Product');

    $response2 = $this->get('/product/' . $product->slug);
    $response2->assertStatus(200);
    $response2->assertSee('Voluptas Deserunt Product');
});

test('customer can submit star rating and comment for delivered product', function () {
    $user = User::factory()->create();

    $cat = Category::create(['name' => 'Tech Items', 'slug' => 'tech-items-' . uniqid(), 'status' => true]);
    $brand = Brand::create(['name' => 'Tech Brand', 'slug' => 'tech-brand-' . uniqid(), 'status' => true]);

    $product = Product::create([
        'name' => 'Wireless Noise Cancelling Headphones',
        'slug' => 'wireless-headphones-' . uniqid(),
        'sku' => 'SKU-' . uniqid(),
        'category_id' => $cat->id,
        'brand_id' => $brand->id,
        'price' => 200,
        'quantity' => 10,
        'status' => true,
    ]);

    $order = Order::create([
        'order_number'    => 'ORD-RATE-' . uniqid(),
        'user_id'         => $user->id,
        'subtotal'        => 200,
        'shipping_cost'   => 0,
        'grand_total'     => 200,
        'payment_method'  => 'stripe',
        'payment_status'  => 'paid',
        'order_status'    => 'delivered',
        'shipping_name'   => 'Audio Fan',
        'shipping_email'  => $user->email,
        'shipping_phone'  => '1234567890',
        'shipping_address'=> '456 Sonic Way',
        'shipping_city'   => 'Austin',
    ]);

    OrderItem::create([
        'order_id'     => $order->id,
        'product_id'   => $product->id,
        'product_name' => $product->name,
        'price'        => $product->price,
        'quantity'     => 1,
        'total'        => 200,
    ]);

    $response = $this->actingAs($user)->post(route('products.reviews.store', $product->id), [
        'rating' => 5,
        'review' => 'Outstanding sound quality, crisp treble, and very comfortable ear cushions!',
    ]);

    $response->assertSessionHas('success');

    $review = Review::where('product_id', $product->id)->where('user_id', $user->id)->first();
    expect($review)->not->toBeNull();
    expect($review->rating)->toBe(5);
    expect($review->review)->toBe('Outstanding sound quality, crisp treble, and very comfortable ear cushions!');
    expect($review->status)->toBe('approved');
});

test('customer can update their rating and review for delivered product', function () {
    $user = User::factory()->create();

    $cat = Category::create(['name' => 'Fashion Items 3', 'slug' => 'fashion-items-' . uniqid(), 'status' => true]);
    $brand = Brand::create(['name' => 'Brand Test 3', 'slug' => 'brand-test-' . uniqid(), 'status' => true]);

    $product = Product::create([
        'name' => 'Leather Watch',
        'slug' => 'leather-watch-' . uniqid(),
        'sku' => 'SKU-' . uniqid(),
        'category_id' => $cat->id,
        'brand_id' => $brand->id,
        'price' => 150,
        'quantity' => 10,
        'status' => true,
    ]);

    $order = Order::create([
        'order_number'    => 'ORD-WATCH-' . uniqid(),
        'user_id'         => $user->id,
        'subtotal'        => 150,
        'shipping_cost'   => 0,
        'grand_total'     => 150,
        'payment_method'  => 'cod',
        'payment_status'  => 'paid',
        'order_status'    => 'delivered',
        'shipping_name'   => 'Watch Guy',
        'shipping_email'  => $user->email,
        'shipping_phone'  => '1234567890',
        'shipping_address'=> '789 Time Blvd',
        'shipping_city'   => 'Chicago',
    ]);

    OrderItem::create([
        'order_id'     => $order->id,
        'product_id'   => $product->id,
        'product_name' => $product->name,
        'price'        => $product->price,
        'quantity'     => 1,
        'total'        => 150,
    ]);

    // Initial rating 4
    Review::create([
        'product_id' => $product->id,
        'user_id'    => $user->id,
        'rating'     => 4,
        'review'     => 'Good watch',
        'status'     => 'approved',
    ]);

    // Update rating to 5
    $response = $this->actingAs($user)->post(route('products.reviews.store', $product->id), [
        'rating' => 5,
        'review' => 'Updated review: After a month of use, this watch is incredible and super durable!',
    ]);

    $response->assertSessionHas('success');

    $review = Review::where('product_id', $product->id)->where('user_id', $user->id)->first();
    expect($review->rating)->toBe(5);
    expect($review->review)->toBe('Updated review: After a month of use, this watch is incredible and super durable!');
});

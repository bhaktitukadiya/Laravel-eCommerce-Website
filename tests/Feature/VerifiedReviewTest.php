<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

test('unpurchased customer cannot review a product', function () {
    $category = Category::create(['name' => 'Tech', 'slug' => 'tech', 'status' => true]);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Sample Laptop',
        'slug' => 'sample-laptop',
        'price' => 999.00,
        'quantity' => 10,
        'status' => true,
    ]);

    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('products.reviews.store', $product->id), [
        'rating' => 5,
        'review' => 'Awesome laptop!',
    ]);

    $response->assertSessionHas('error', 'Only customers who have purchased this product can leave a review.');
    $this->assertDatabaseMissing('reviews', [
        'product_id' => $product->id,
        'user_id' => $user->id,
    ]);
});

test('verified customer who purchased product can submit a review', function () {
    $category = Category::create(['name' => 'Audio', 'slug' => 'audio', 'status' => true]);
    $product = Product::create([
        'category_id' => $category->id,
        'name' => 'Noise Cancelling Headphones',
        'slug' => 'noise-cancelling-headphones',
        'price' => 199.00,
        'quantity' => 10,
        'status' => true,
    ]);

    $user = User::factory()->create();

    // Create completed order with product item for this customer
    $order = Order::create([
        'order_number' => 'ORD-TEST-001',
        'user_id' => $user->id,
        'subtotal' => 199.00,
        'grand_total' => 209.00,
        'payment_method' => 'stripe',
        'payment_status' => 'paid',
        'order_status' => 'delivered',
        'shipping_name' => $user->name,
        'shipping_email' => $user->email,
        'shipping_phone' => '1234567890',
        'shipping_address' => '123 Test St',
        'shipping_city' => 'Test City',
    ]);

    $order->items()->create([
        'product_id' => $product->id,
        'product_name' => $product->name,
        'price' => $product->price,
        'quantity' => 1,
        'total' => 199.00,
    ]);

    expect($product->isPurchasedBy($user))->toBeTrue();

    $response = $this->actingAs($user)->post(route('products.reviews.store', $product->id), [
        'rating' => 5,
        'review' => 'Incredible noise cancellation!',
    ]);

    $response->assertSessionHas('success');
    $this->assertDatabaseHas('reviews', [
        'product_id' => $product->id,
        'user_id' => $user->id,
        'rating' => 5,
        'review' => 'Incredible noise cancellation!',
        'status' => 'approved',
    ]);
});

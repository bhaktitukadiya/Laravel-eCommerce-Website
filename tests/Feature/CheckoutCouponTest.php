<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;

test('customer can apply discount coupon directly on checkout page', function () {
    $user = User::factory()->create();

    $cat = Category::create(['name' => 'Fashion Cup', 'slug' => 'fashion-cup-' . uniqid(), 'status' => true]);
    $brand = Brand::create(['name' => 'Brand Cup', 'slug' => 'brand-cup-' . uniqid(), 'status' => true]);

    $product = Product::create([
        'name' => 'Designer Blazer',
        'slug' => 'designer-blazer-' . uniqid(),
        'sku' => 'BLAZER-01',
        'category_id' => $cat->id,
        'brand_id' => $brand->id,
        'price' => 500,
        'quantity' => 10,
        'status' => true,
    ]);

    // Create 20% discount coupon
    $coupon = Coupon::create([
        'code' => 'SAVE20',
        'discount_type' => 'percent',
        'discount_value' => 20,
        'min_purchase' => 100,
        'max_discount' => 100,
        'status' => true,
    ]);

    // Add to cart
    $this->actingAs($user)->post(route('cart.add', $product->id), ['quantity' => 1]);

    // Apply coupon via checkout endpoint
    $response = $this->actingAs($user)->postJson(route('checkout.coupon.apply'), [
        'coupon_code' => 'SAVE20',
    ]);

    $response->assertStatus(200);
    $response->assertJson([
        'status' => 'success',
        'coupon_code' => 'SAVE20',
        'discount_amount' => 100,
    ]);

    // View checkout page with applied coupon
    $checkoutView = $this->actingAs($user)->get(route('checkout.index'));
    $checkoutView->assertStatus(200);
    $checkoutView->assertSee('SAVE20');
    $checkoutView->assertSee('Saved');
});

test('customer can remove applied coupon from checkout page', function () {
    $user = User::factory()->create();

    $cat = Category::create(['name' => 'Fashion Cup 2', 'slug' => 'fashion-cup2-' . uniqid(), 'status' => true]);
    $brand = Brand::create(['name' => 'Brand Cup 2', 'slug' => 'brand-cup2-' . uniqid(), 'status' => true]);

    $product = Product::create([
        'name' => 'Silk Dress',
        'slug' => 'silk-dress-' . uniqid(),
        'sku' => 'SILK-01',
        'category_id' => $cat->id,
        'brand_id' => $brand->id,
        'price' => 400,
        'quantity' => 10,
        'status' => true,
    ]);

    $coupon = Coupon::create([
        'code' => 'FLAT50',
        'discount_type' => 'fixed',
        'discount_value' => 50,
        'status' => true,
    ]);

    $this->actingAs($user)->post(route('cart.add', $product->id), ['quantity' => 1]);
    $this->actingAs($user)->postJson(route('checkout.coupon.apply'), ['coupon_code' => 'FLAT50']);

    // Remove coupon
    $removeResponse = $this->actingAs($user)->postJson(route('checkout.coupon.remove'));
    $removeResponse->assertStatus(200);
    $removeResponse->assertJson(['status' => 'success']);
});

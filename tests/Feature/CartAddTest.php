<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;

test('customer can add product to cart using numeric product ID', function () {
    $cat = Category::create(['name' => 'Bags', 'slug' => 'bags-' . uniqid(), 'status' => true]);
    $brand = Brand::create(['name' => 'Brand Bag', 'slug' => 'brand-bag-' . uniqid(), 'status' => true]);

    $product = Product::create([
        'name' => 'Leather Travel Bag',
        'slug' => 'leather-travel-bag-' . uniqid(),
        'sku' => 'SKU-' . uniqid(),
        'category_id' => $cat->id,
        'brand_id' => $brand->id,
        'price' => 350,
        'quantity' => 15,
        'status' => true,
    ]);

    $response = $this->post(route('cart.add', $product->id), [
        'quantity' => 1,
    ]);

    $response->assertSessionHas('success');
    $response->assertRedirect();
});

test('customer can add product to cart using product slug', function () {
    $cat = Category::create(['name' => 'Accessories', 'slug' => 'acc-' . uniqid(), 'status' => true]);
    $brand = Brand::create(['name' => 'Brand Acc', 'slug' => 'brand-acc-' . uniqid(), 'status' => true]);

    $product = Product::create([
        'name' => 'Silk Scarf',
        'slug' => 'silk-scarf-' . uniqid(),
        'sku' => 'SKU-' . uniqid(),
        'category_id' => $cat->id,
        'brand_id' => $brand->id,
        'price' => 75,
        'quantity' => 20,
        'status' => true,
    ]);

    $response = $this->post('/cart/add/' . $product->slug, [
        'quantity' => 2,
    ]);

    $response->assertSessionHas('success');
    $response->assertRedirect();
});

test('authenticated user can toggle wishlist using numeric product ID and slug', function () {
    $user = User::factory()->create();

    $cat = Category::create(['name' => 'Shoes', 'slug' => 'shoes-' . uniqid(), 'status' => true]);
    $brand = Brand::create(['name' => 'Shoe Brand', 'slug' => 'shoe-brand-' . uniqid(), 'status' => true]);

    $product = Product::create([
        'name' => 'Oxford Shoes',
        'slug' => 'oxford-shoes-' . uniqid(),
        'sku' => 'SKU-' . uniqid(),
        'category_id' => $cat->id,
        'brand_id' => $brand->id,
        'price' => 190,
        'quantity' => 10,
        'status' => true,
    ]);

    // Test with numeric ID
    $response1 = $this->actingAs($user)->post(route('wishlist.toggle', $product->id));
    $response1->assertSessionHas('success');

    // Test toggle off with slug
    $response2 = $this->actingAs($user)->post('/wishlist/toggle/' . $product->slug);
    $response2->assertSessionHas('info');
});

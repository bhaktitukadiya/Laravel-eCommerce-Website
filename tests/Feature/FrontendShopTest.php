<?php

use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Support\Str;

test('home page loads correctly with featured products and categories', function () {
    $category = Category::create(['name' => 'Fashion Apparel', 'slug' => 'fashion-apparel', 'status' => true]);
    $brand = Brand::create(['name' => 'Nike', 'slug' => 'nike', 'status' => true]);
    Product::create([
        'name' => 'Air Jordan Shoes',
        'slug' => 'air-jordan-shoes',
        'sku' => 'AIR-JORDAN',
        'category_id' => $category->id,
        'brand_id' => $brand->id,
        'price' => 1200,
        'quantity' => 15,
        'status' => true,
        'is_featured' => true,
    ]);

    $response = $this->get(route('home'));
    $response->assertStatus(200);
    $response->assertSee('Fashion Apparel');
    $response->assertSee('Air Jordan Shoes');
});

test('shop page renders with faceted search and category filters', function () {
    $cat1 = Category::create(['name' => 'Footwear Items', 'slug' => 'footwear-items', 'status' => true]);
    $cat2 = Category::create(['name' => 'Watches Items', 'slug' => 'watches-items', 'status' => true]);
    
    $p1 = Product::create(['name' => 'Running Sneakers', 'slug' => 'running-sneakers', 'sku' => 'SNK-1', 'category_id' => $cat1->id, 'status' => true, 'price' => 500, 'quantity' => 10]);
    $p2 = Product::create(['name' => 'Luxury Chronograph Watch', 'slug' => 'luxury-watch', 'sku' => 'WCH-1', 'category_id' => $cat2->id, 'status' => true, 'price' => 2000, 'quantity' => 5]);

    $response = $this->get(route('shop.index', ['category' => $cat1->id]));
    $response->assertStatus(200);
    $response->assertSee('Running Sneakers');
    $response->assertDontSee('Luxury Chronograph Watch');
});

test('customer can add item to cart and apply promo coupon', function () {
    $cat = Category::create(['name' => 'Clothing', 'slug' => 'clothing', 'status' => true]);
    $product = Product::create(['name' => 'Polo T-Shirt', 'slug' => 'polo-tshirt', 'sku' => 'POLO-1', 'category_id' => $cat->id, 'price' => 1000, 'quantity' => 10, 'status' => true]);
    $coupon = Coupon::create([
        'code' => 'SAVE100',
        'discount_type' => 'fixed',
        'discount_value' => 100,
        'min_purchase' => 500,
        'status' => true,
    ]);

    $response = $this->post(route('cart.add', $product->id), ['quantity' => 2]);
    $response->assertSessionHas('success');

    $cartResponse = $this->get(route('cart.index'));
    $cartResponse->assertSee('Polo T-Shirt');

    $couponResponse = $this->post(route('cart.coupon'), ['coupon_code' => 'SAVE100']);
    $couponResponse->assertSessionHas('success');
});

test('guest adding wishlist item is redirected to login page', function () {
    $cat = Category::create(['name' => 'Clothing 2', 'slug' => 'clothing-2', 'status' => true]);
    $product = Product::create(['name' => 'Denim Jacket', 'slug' => 'denim-jacket', 'sku' => 'DNM-1', 'category_id' => $cat->id, 'price' => 1500, 'quantity' => 5, 'status' => true]);

    $response = $this->post(route('wishlist.toggle', $product->id));
    $response->assertRedirect(route('login'));
});

test('authenticated customer can add wishlist item saved with associated user_id', function () {
    $cat = Category::create(['name' => 'Clothing 3', 'slug' => 'clothing-3', 'status' => true]);
    $product = Product::create(['name' => 'Leather Shoes', 'slug' => 'leather-shoes', 'sku' => 'LTH-1', 'category_id' => $cat->id, 'price' => 2500, 'quantity' => 5, 'status' => true]);
    
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('wishlist.toggle', $product->id));
    $response->assertSessionHas('success');

    $wishlist = Wishlist::where('user_id', $user->id)->where('product_id', $product->id)->first();
    expect($wishlist)->not->toBeNull();
    expect($wishlist->user_id)->toBe($user->id);
    expect($wishlist->product_id)->toBe($product->id);
});

test('customer can register and sign in', function () {
    $response = $this->post('/register', [
        'name' => 'Karan Johar',
        'email' => 'karan@example.com',
        'phone' => '9988776655',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $this->assertAuthenticated();

    $user = User::where('email', 'karan@example.com')->first();
    expect($user->hasRole('Customer'))->toBeTrue();
});

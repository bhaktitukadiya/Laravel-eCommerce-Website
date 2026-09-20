<?php

use App\Models\User;
use App\Models\UserAddress;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;

test('authenticated customer can access saved addresses page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('customer.addresses.index'));

    $response->assertStatus(200);
    $response->assertSee('Saved Delivery Addresses');
});

test('customer can create a new address and first address is marked as default', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('customer.addresses.store'), [
        'label'   => 'Home',
        'name'    => 'John Doe',
        'phone'   => '+1 555-1234',
        'address' => '123 Main Street',
        'city'    => 'Metropolis',
        'state'   => 'NY',
        'zip'     => '10001',
        'country' => 'USA',
    ]);

    $response->assertSessionHas('success');

    $address = UserAddress::where('user_id', $user->id)->first();
    expect($address)->not->toBeNull();
    expect($address->is_default)->toBeTrue();
    expect($address->city)->toBe('Metropolis');
});

test('customer can set an address as default', function () {
    $user = User::factory()->create();

    $addr1 = UserAddress::create([
        'user_id'    => $user->id,
        'label'      => 'Home',
        'name'       => 'John Doe',
        'phone'      => '+1 555-1234',
        'address'    => '123 Main Street',
        'city'       => 'Metropolis',
        'is_default' => true,
    ]);

    $addr2 = UserAddress::create([
        'user_id'    => $user->id,
        'label'      => 'Office',
        'name'       => 'John Doe Work',
        'phone'      => '+1 555-5678',
        'address'    => '456 Market St',
        'city'       => 'Gotham',
        'is_default' => false,
    ]);

    $response = $this->actingAs($user)->patch(route('customer.addresses.default', $addr2->id));

    $response->assertSessionHas('success');

    expect($addr1->fresh()->is_default)->toBeFalse();
    expect($addr2->fresh()->is_default)->toBeTrue();
});

test('checkout page pre-selects customer default address', function () {
    $user = User::factory()->create();

    $addr = UserAddress::create([
        'user_id'    => $user->id,
        'label'      => 'Home',
        'name'       => 'Default Customer',
        'phone'      => '+1 555-9999',
        'address'    => '789 Elm St',
        'city'       => 'Star City',
        'zip'        => '90210',
        'is_default' => true,
    ]);

    $cat = Category::create(['name' => 'Fashion Items', 'slug' => 'fashion-items-' . uniqid(), 'status' => true]);
    $brand = Brand::create(['name' => 'Brand Test', 'slug' => 'brand-test-' . uniqid(), 'status' => true]);

    $product = Product::create([
        'name' => 'Test Product',
        'slug' => 'test-product-' . uniqid(),
        'sku' => 'SKU-' . uniqid(),
        'category_id' => $cat->id,
        'brand_id' => $brand->id,
        'price' => 100,
        'quantity' => 10,
        'status' => true,
    ]);

    $cart = Cart::create(['user_id' => $user->id]);
    CartItem::create([
        'cart_id'    => $cart->id,
        'product_id' => $product->id,
        'price'      => $product->price,
        'quantity'   => 1,
    ]);

    $response = $this->actingAs($user)->get(route('checkout.index'));

    $response->assertStatus(200);
    $response->assertSee('Default Customer');
    $response->assertSee('789 Elm St');
    $response->assertSee('Star City');
});

test('customer checkout process auto saves first shipping address as default', function () {
    $user = User::factory()->create();

    $cat = Category::create(['name' => 'Fashion Items 2', 'slug' => 'fashion-items-' . uniqid(), 'status' => true]);
    $brand = Brand::create(['name' => 'Brand Test 2', 'slug' => 'brand-test-' . uniqid(), 'status' => true]);

    $product = Product::create([
        'name' => 'Test Product 2',
        'slug' => 'test-product-' . uniqid(),
        'sku' => 'SKU-' . uniqid(),
        'category_id' => $cat->id,
        'brand_id' => $brand->id,
        'price' => 250,
        'quantity' => 10,
        'status' => true,
    ]);

    $cart = Cart::create(['user_id' => $user->id]);
    CartItem::create([
        'cart_id'    => $cart->id,
        'product_id' => $product->id,
        'price'      => $product->price,
        'quantity'   => 1,
    ]);

    $response = $this->actingAs($user)->post(route('checkout.process'), [
        'shipping_name'    => 'Jane Watson',
        'shipping_email'   => 'jane@example.com',
        'shipping_phone'   => '+1 555-4321',
        'shipping_address' => '55 Ocean Avenue, Suite 4B',
        'shipping_city'    => 'San Francisco',
        'shipping_zip'     => '94107',
        'payment_method'   => 'cod',
    ]);

    $response->assertRedirect();

    $saved = UserAddress::where('user_id', $user->id)->first();
    expect($saved)->not->toBeNull();
    expect($saved->name)->toBe('Jane Watson');
    expect($saved->city)->toBe('San Francisco');
    expect($saved->is_default)->toBeTrue();
});

test('customer can create address with custom title when Other is selected', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('customer.addresses.store'), [
        'label'        => 'Other',
        'custom_label' => 'Parents Villa',
        'name'         => 'Robert Doe',
        'phone'        => '+1 555-8888',
        'address'      => '99 Palm Beach Road',
        'city'         => 'Miami',
        'zip'          => '33101',
    ]);

    $response->assertSessionHas('success');

    $address = UserAddress::where('user_id', $user->id)->first();
    expect($address)->not->toBeNull();
    expect($address->label)->toBe('Parents Villa');
});

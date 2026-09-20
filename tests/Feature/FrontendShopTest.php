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

test('shop page returns json with rendered cards for ajax infinite scroll requests', function () {
    $cat = Category::create(['name' => 'Bags', 'slug' => 'bags', 'status' => true]);
    Product::create(['name' => 'Leather Backpack', 'slug' => 'leather-backpack', 'sku' => 'BP-1', 'category_id' => $cat->id, 'status' => true, 'price' => 300, 'quantity' => 10]);

    $response = $this->getJson(route('shop.index', ['page' => 1]));
    $response->assertStatus(200);
    $response->assertJsonStructure([
        'html',
        'count',
        'next_page_url',
        'has_more',
        'current_page',
        'last_page',
        'first_item',
        'last_item',
        'total',
    ]);
    expect($response->json('total'))->toBeGreaterThanOrEqual(1);
    expect($response->json('html'))->toContain('Leather Backpack');
});

test('shop latest and sale routes redirect with appropriate query parameters', function () {
    $r1 = $this->get('/shop/latest');
    $r1->assertRedirect(route('shop.index', ['sort' => 'latest']));

    $r2 = $this->get('/shop/sale');
    $r2->assertRedirect(route('shop.index', ['on_sale' => 1]));

    $r3 = $this->get('/shop/1');
    $r3->assertRedirect(route('shop.index', ['category' => 1]));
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

test('wishlisted products render with filled red heart for authenticated user', function () {
    $cat = Category::create(['name' => 'Clothing 4', 'slug' => 'clothing-4', 'status' => true]);
    $product = Product::create(['name' => 'Silk Scarf', 'slug' => 'silk-scarf', 'sku' => 'SCF-1', 'category_id' => $cat->id, 'price' => 800, 'quantity' => 10, 'status' => true]);

    $user = User::factory()->create();
    Wishlist::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
    ]);

    $response = $this->actingAs($user)->get(route('shop.index'));
    $response->assertStatus(200);
    $response->assertSee('fa-solid fa-heart text-danger', false);
    $response->assertSee('wishlisted', false);
});

test('wishlist ajax toggle returns json payload and updates count', function () {
    $cat = Category::create(['name' => 'Clothing 5', 'slug' => 'clothing-5', 'status' => true]);
    $product = Product::create(['name' => 'Wool Sweater', 'slug' => 'wool-sweater', 'sku' => 'SWT-1', 'category_id' => $cat->id, 'price' => 1200, 'quantity' => 10, 'status' => true]);

    $user = User::factory()->create();

    // Toggle ON
    $response = $this->actingAs($user)->postJson(route('wishlist.toggle', $product->id));
    $response->assertStatus(200);
    $response->assertJson([
        'status' => 'added',
        'is_wishlisted' => true,
        'count' => 1,
    ]);

    // Toggle OFF
    $response2 = $this->actingAs($user)->postJson(route('wishlist.toggle', $product->id));
    $response2->assertStatus(200);
    $response2->assertJson([
        'status' => 'removed',
        'is_wishlisted' => false,
        'count' => 0,
    ]);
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

test('faq and help support center pages load properly', function () {
    $rFaq = $this->get(route('pages.faq'));
    $rFaq->assertStatus(200);
    $rFaq->assertSee('How can we help you?');
    $rFaq->assertSee('Browse FAQs');

    $rHelp = $this->get('/help');
    $rHelp->assertStatus(200);

    $rSupport = $this->get('/support');
    $rSupport->assertStatus(200);
    $rSupport->assertSee('Contact Us');
});

test('breadcrumbs render properly across frontend pages with schema markup', function () {
    $response = $this->get(route('shop.index'));
    $response->assertStatus(200);
    $response->assertSee('th-breadcrumbs');
    $response->assertSee('schema.org/BreadcrumbList');
    $response->assertSee('Home');
    $response->assertSee('Shop');

    $rCart = $this->get(route('cart.index'));
    $rCart->assertStatus(200);
    $rCart->assertSee('Shopping Bag');

    $rFaq = $this->get(route('pages.faq'));
    $rFaq->assertStatus(200);
    $rFaq->assertSee('Help & FAQs');
});

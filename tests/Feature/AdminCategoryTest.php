<?php

use App\Models\Category;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

test('admin can view categories list with icon and banner', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    Category::create([
        'name' => 'Electronics & Gadgets',
        'slug' => 'electronics-gadgets',
        'image' => 'categories/electronics_icon.jpg',
        'banner_image' => 'categories/banners/electronics_banner.jpg',
        'status' => true,
    ]);

    $response = $this->actingAs($admin)->get(route('admin.categories.index'));
    $response->assertStatus(200);
    $response->assertSee('Electronics & Gadgets');
    $response->assertSee('Header Banner');
});

test('admin can create category with both thumbnail and banner image', function () {
    Storage::fake('public');

    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    $icon = UploadedFile::fake()->image('icon.png');
    $banner = UploadedFile::fake()->image('hero_banner.jpg', 1400, 350);

    $response = $this->actingAs($admin)->post(route('admin.categories.store'), [
        'name' => 'Home Living',
        'image' => $icon,
        'banner_image' => $banner,
        'status' => 1,
    ]);

    $response->assertRedirect(route('admin.categories.index'));

    $category = Category::where('name', 'Home Living')->first();
    expect($category)->not->toBeNull();
    expect($category->image)->not->toBeNull();
    expect($category->banner_image)->not->toBeNull();

    Storage::disk('public')->assertExists($category->image);
    Storage::disk('public')->assertExists($category->banner_image);
});

test('admin can update category and replace banner image', function () {
    Storage::fake('public');

    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    $oldBanner = UploadedFile::fake()->image('old_banner.jpg');
    $oldPath = $oldBanner->store('categories/banners', 'public');

    $category = Category::create([
        'name' => 'Fashion Men',
        'slug' => 'fashion-men',
        'banner_image' => $oldPath,
        'status' => true,
    ]);

    $newBanner = UploadedFile::fake()->image('new_banner.jpg');

    $response = $this->actingAs($admin)->put(route('admin.categories.update', $category->id), [
        'name' => 'Men Fashion Collection',
        'banner_image' => $newBanner,
        'status' => 1,
    ]);

    $response->assertRedirect(route('admin.categories.index'));

    $category->refresh();
    expect($category->name)->toBe('Men Fashion Collection');
    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($category->banner_image);
});

test('frontend shop page renders category hero banner when category is active', function () {
    $category = Category::create([
        'name' => 'Luxury Timepieces',
        'slug' => 'luxury-timepieces',
        'banner_image' => 'https://images.unsplash.com/photo-1524805444758-089113d48a6d?w=1400',
        'status' => true,
    ]);

    $response = $this->get(route('shop.index', ['category' => $category->id]));
    $response->assertStatus(200);
    $response->assertSee('th-category-banner', false);
    $response->assertSee($category->banner_image, false);
});

<?php

use App\Models\Slider;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    Storage::fake('public');
});

test('admin can view sliders list', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    Slider::create([
        'title' => 'Festive Luxury Sale',
        'badge' => 'EXCLUSIVE',
        'image' => 'sliders/sample.jpg',
        'status' => true,
        'serial_number' => 1,
    ]);

    $response = $this->actingAs($admin)->get(route('admin.sliders.index'));
    $response->assertStatus(200);
    $response->assertSee('Festive Luxury Sale');
    $response->assertSee('Hero Carousel Sliders');
});

test('admin can create a new slider with image', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    $file = UploadedFile::fake()->image('banner.jpg', 1920, 600);

    $response = $this->actingAs($admin)->post(route('admin.sliders.store'), [
        'title' => 'New Season Trend',
        'subtitle' => 'Flat 50% Off',
        'badge' => 'HOT DEAL',
        'description' => 'Latest collection tailored for perfection',
        'image' => $file,
        'btn_text' => 'Shop Now',
        'btn_link' => '/shop',
        'text_color' => 'dark',
        'text_position' => 'left',
        'serial_number' => 1,
        'status' => 1,
    ]);

    $response->assertRedirect(route('admin.sliders.index'));
    $response->assertSessionHas('success');

    $slider = Slider::where('title', 'New Season Trend')->first();
    expect($slider)->not->toBeNull();
    expect($slider->badge)->toBe('HOT DEAL');
    Storage::disk('public')->assertExists($slider->image);
});

test('admin can update an existing slider', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    $slider = Slider::create([
        'title' => 'Old Title',
        'image' => 'sliders/old.jpg',
        'status' => true,
        'serial_number' => 1,
    ]);

    $response = $this->actingAs($admin)->put(route('admin.sliders.update', $slider->id), [
        'title' => 'Updated Festive Banner',
        'badge' => 'SUPER SALE',
        'text_color' => 'light',
        'text_position' => 'center',
        'serial_number' => 2,
        'status' => 1,
    ]);

    $response->assertRedirect(route('admin.sliders.index'));
    expect($slider->fresh()->title)->toBe('Updated Festive Banner');
    expect($slider->fresh()->text_color)->toBe('light');
    expect($slider->fresh()->serial_number)->toBe(2);
});

test('admin can toggle slider active status', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    $slider = Slider::create([
        'title' => 'Status Toggle Banner',
        'image' => 'sliders/sample.jpg',
        'status' => true,
        'serial_number' => 1,
    ]);

    $response = $this->actingAs($admin)->patch(route('admin.sliders.toggle-status', $slider->id));
    $response->assertRedirect();
    expect($slider->fresh()->status)->toBeFalse();

    $response2 = $this->actingAs($admin)->patch(route('admin.sliders.toggle-status', $slider->id));
    expect($slider->fresh()->status)->toBeTrue();
});

test('admin can delete a slider and its image files', function () {
    $adminRole = Role::firstOrCreate(['name' => 'Admin']);
    $admin = User::factory()->create();
    $admin->assignRole($adminRole);

    $file = UploadedFile::fake()->image('banner_to_delete.jpg');
    $path = $file->store('sliders', 'public');

    $slider = Slider::create([
        'title' => 'Slide To Delete',
        'image' => $path,
        'status' => true,
        'serial_number' => 5,
    ]);

    Storage::disk('public')->assertExists($path);

    $response = $this->actingAs($admin)->delete(route('admin.sliders.destroy', $slider->id));
    $response->assertRedirect(route('admin.sliders.index'));
    expect(Slider::find($slider->id))->toBeNull();
    Storage::disk('public')->assertMissing($path);
});

test('frontend home page displays active sliders and hides inactive ones', function () {
    Slider::create([
        'title' => 'Active Summer Banner',
        'badge' => 'ACTIVE ONLY',
        'image' => 'sliders/active.jpg',
        'status' => true,
        'serial_number' => 1,
    ]);

    Slider::create([
        'title' => 'Hidden Winter Banner',
        'badge' => 'INACTIVE BADGE',
        'image' => 'sliders/inactive.jpg',
        'status' => false,
        'serial_number' => 2,
    ]);

    $response = $this->get(route('home'));
    $response->assertStatus(200);
    $response->assertSee('Active Summer Banner');
    $response->assertDontSee('Hidden Winter Banner');
});

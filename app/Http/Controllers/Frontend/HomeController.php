<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Slider;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Database\Schema\Blueprint;

class HomeController extends Controller
{
    /**
     * Ensure sliders database table exists automatically.
     */
    protected function ensureSlidersTableExists(): void
    {
        if (!Schema::hasTable('sliders')) {
            try {
                Artisan::call('migrate', ['--force' => true]);
            } catch (\Throwable $e) {}

            if (!Schema::hasTable('sliders')) {
                try {
                    Schema::create('sliders', function (Blueprint $table) {
                        $table->id();
                        $table->string('badge')->nullable();
                        $table->string('title');
                        $table->string('subtitle')->nullable();
                        $table->text('description')->nullable();
                        $table->string('image');
                        $table->string('mobile_image')->nullable();
                        $table->string('btn_text')->nullable();
                        $table->string('btn_link')->nullable();
                        $table->string('btn_text_2')->nullable();
                        $table->string('btn_link_2')->nullable();
                        $table->string('text_color', 20)->default('light');
                        $table->string('text_position', 20)->default('left');
                        $table->integer('serial_number')->default(0);
                        $table->boolean('status')->default(true);
                        $table->timestamps();
                    });

                    Artisan::call('db:seed', ['--class' => 'SliderSeeder', '--force' => true]);
                } catch (\Throwable $e) {}
            }
        }
    }

    public function index()
    {
        $this->ensureSlidersTableExists();

        $categories = Category::where('status', true)->with('subCategories')->get();
        $brands = Brand::where('status', true)->get();
        $sliders = Schema::hasTable('sliders')
            ? Slider::active()->ordered()->get()
            : collect();
        
        $featuredProducts = Product::where('status', true)
            ->with('category', 'brand', 'images', 'reviews')
            ->latest()
            ->take(8)
            ->get();

        $trendingProducts = Product::where('status', true)
            ->with('category', 'brand', 'images', 'reviews')
            ->latest()
            ->take(8)
            ->get();

        $newArrivals = Product::where('status', true)
            ->with('category', 'brand', 'images', 'reviews')
            ->latest()
            ->skip(8)
            ->take(8)
            ->get();

        $bestSellers = Product::where('status', true)
            ->with('category', 'brand', 'images', 'reviews')
            ->inRandomOrder()
            ->take(8)
            ->get();

        $onSaleProducts = Product::where('status', true)
            ->whereNotNull('sale_price')
            ->where('sale_price', '>', 0)
            ->with('category', 'brand', 'images', 'reviews')
            ->take(8)
            ->get();

        $latestReviews = \App\Models\Review::where('status', 'approved')
            ->with(['user', 'product'])
            ->latest()
            ->take(6)
            ->get();

        return view('frontend.home.index', compact(
            'categories', 
            'brands', 
            'sliders',
            'featuredProducts', 
            'trendingProducts',
            'newArrivals',
            'bestSellers',
            'onSaleProducts',
            'latestReviews'
        ));
    }
}

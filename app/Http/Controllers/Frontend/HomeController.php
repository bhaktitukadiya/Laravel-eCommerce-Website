<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', true)->with('subCategories')->get();
        $brands = Brand::where('status', true)->get();
        
        $featuredProducts = Product::where('status', true)
            ->with('category', 'brand', 'images', 'reviews')
            ->latest()
            ->take(8)
            ->get();

        $trendingProducts = Product::where('status', true)
            ->with('category', 'brand', 'images', 'reviews')
            ->latest()
            ->take(12)
            ->get();

        return view('frontend.home.index', compact('categories', 'brands', 'featuredProducts', 'trendingProducts'));
    }
}

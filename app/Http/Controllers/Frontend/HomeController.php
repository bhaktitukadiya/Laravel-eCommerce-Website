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
            'featuredProducts', 
            'trendingProducts',
            'newArrivals',
            'bestSellers',
            'onSaleProducts',
            'latestReviews'
        ));
    }
}

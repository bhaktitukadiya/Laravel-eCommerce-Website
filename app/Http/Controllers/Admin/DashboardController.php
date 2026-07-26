<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalSubCategories = SubCategory::count();
        $totalBrands = Brand::count();
        $totalCoupons = Coupon::count();
        $activeCoupons = Coupon::where('status', true)->count();
        $totalUsers = User::count();
        $totalCustomers = User::role('Customer')->count();

        // Calculate total inventory value
        $totalInventoryValue = Product::sum('price');

        // Recent Products
        $recentProducts = Product::with('category', 'brand')->latest()->take(5)->get();

        // Active Coupons List
        $coupons = Coupon::latest()->take(4)->get();

        return view('admin.dashboard.index', compact(
            'totalProducts',
            'totalCategories',
            'totalSubCategories',
            'totalBrands',
            'totalCoupons',
            'activeCoupons',
            'totalUsers',
            'totalCustomers',
            'totalInventoryValue',
            'recentProducts',
            'coupons'
        ));
    }
}

<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Display customer account dashboard with order metrics and recent orders.
     */
    public function dashboard()
    {
        $user = Auth::user();

        $recentOrders = Order::where(function ($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->orWhere('shipping_email', $user->email);
        })
        ->with('items.product')
        ->latest()
        ->take(5)
        ->get();

        $totalOrdersCount = Order::where(function ($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->orWhere('shipping_email', $user->email);
        })->count();

        $totalSpent = Order::where(function ($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->orWhere('shipping_email', $user->email);
        })->sum('grand_total');

        return view('frontend.account.dashboard', compact('user', 'recentOrders', 'totalOrdersCount', 'totalSpent'));
    }

    /**
     * Display customer order history page with product ratings.
     */
    public function orders()
    {
        $user = Auth::user();

        $orders = Order::where(function ($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->orWhere('shipping_email', $user->email);
        })
        ->with('items.product')
        ->latest()
        ->paginate(10);

        // Fetch user reviews indexed by product_id
        $userReviews = Review::where('user_id', $user->id)->get()->keyBy('product_id');

        return view('frontend.account.orders', compact('user', 'orders', 'userReviews'));
    }
}

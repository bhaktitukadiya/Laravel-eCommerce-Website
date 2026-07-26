<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Display customer account dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        return view('frontend.account.dashboard', compact('user'));
    }

    /**
     * Display customer orders page (placeholder for orders history).
     */
    public function orders()
    {
        $user = Auth::user();
        return view('frontend.account.orders', compact('user'));
    }
}

<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Display customer wishlist page.
     */
    public function index()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())->with('product.category', 'product.brand', 'product.images')->get();
        return view('frontend.wishlist.index', compact('wishlists'));
    }

    /**
     * Toggle product in wishlist.
     */
    public function toggle(Product $product)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please sign in to save products to your wishlist.');
        }

        $existing = Wishlist::where('user_id', Auth::id())->where('product_id', $product->id)->first();

        if ($existing) {
            $existing->delete();
            return back()->with('info', "{$product->name} removed from your wishlist.");
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        return back()->with('success', "{$product->name} saved to your wishlist!");
    }
}

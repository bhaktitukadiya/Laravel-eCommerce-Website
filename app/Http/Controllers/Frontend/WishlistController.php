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
    public function toggle(\Illuminate\Http\Request $request, $product)
    {
        $productModel = ($product instanceof Product)
            ? $product
            : Product::where('id', $product)->orWhere('slug', $product)->firstOrFail();

        if (!Auth::check()) {
            if ($request->wantsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'status' => 'unauthenticated',
                    'redirect' => route('login'),
                    'message' => 'Please sign in to save products to your wishlist.',
                ], 401);
            }
            return redirect()->route('login')->with('error', 'Please sign in to save products to your wishlist.');
        }

        $existing = Wishlist::where('user_id', Auth::id())->where('product_id', $productModel->id)->first();

        if ($existing) {
            $existing->delete();
            $wishlistCount = Wishlist::where('user_id', Auth::id())->count();

            if ($request->wantsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'status' => 'removed',
                    'is_wishlisted' => false,
                    'count' => $wishlistCount,
                    'message' => "{$productModel->name} removed from your wishlist.",
                ]);
            }

            return back()->with('info', "{$productModel->name} removed from your wishlist.");
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $productModel->id,
        ]);

        $wishlistCount = Wishlist::where('user_id', Auth::id())->count();

        if ($request->wantsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json([
                'status' => 'added',
                'is_wishlisted' => true,
                'count' => $wishlistCount,
                'message' => "{$productModel->name} added to your wishlist.",
            ]);
        }

        return back()->with('success', "{$productModel->name} added to your wishlist.");
    }
}

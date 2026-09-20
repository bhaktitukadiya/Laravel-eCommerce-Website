<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Store or update a product review (Enforces Verified Purchase Rule).
     */
    public function store(Request $request, $product)
    {
        $productModel = ($product instanceof Product)
            ? $product
            : Product::where('slug', $product)->orWhere('id', $product)->firstOrFail();

        $user = Auth::user();

        // 1. Verify User Authentication
        if (!$user) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => 'You must be logged in to review products.'], 401);
            }
            return back()->with('error', 'You must be logged in to review products.');
        }

        // 2. Verified Customer Purchase Check (CRITICAL)
        if (!$productModel->isPurchasedBy($user)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Only customers who have purchased this product can leave a review.'], 403);
            }
            return back()->with('error', 'Only customers who have purchased this product can leave a review.');
        }

        // 3. Validate input
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        // 4. Save or Update Review
        $review = Review::updateOrCreate([
            'product_id' => $productModel->id,
            'user_id'    => $user->id,
        ], [
            'rating'     => $request->rating,
            'review'     => $request->review,
            'status'     => 'approved',
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Thank you! Your rating and review for ' . $productModel->name . ' have been recorded successfully.',
                'review'  => $review,
            ]);
        }

        return back()->with('success', 'Thank you! Your rating and review for ' . $productModel->name . ' have been submitted successfully.');
    }
}

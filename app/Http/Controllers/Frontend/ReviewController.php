<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Store a product review (Enforces Verified Purchase Rule).
     */
    public function store(Request $request, Product $product)
    {
        $user = auth()->user();

        // 1. Verify User Authentication
        if (!$user) {
            return back()->with('error', 'You must be logged in to review products.');
        }

        // 2. Verified Customer Purchase Check (CRITICAL)
        if (!$product->isPurchasedBy($user)) {
            return back()->with('error', 'Only customers who have purchased this product can leave a review.');
        }

        // 3. Prevent duplicate reviews per product per customer
        $existingReview = Review::where('product_id', $product->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingReview) {
            return back()->with('error', 'You have already submitted a review for this product.');
        }

        // 4. Validate input
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        // 5. Save Review
        Review::create([
            'product_id' => $product->id,
            'user_id' => $user->id,
            'rating' => $request->rating,
            'review' => $request->review,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Thank you! Your verified purchase review has been submitted for admin approval.');
    }
}

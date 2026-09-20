<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display customer shopping cart page.
     */
    public function index()
    {
        $cart = CartService::getCart();
        return view('frontend.cart.index', compact('cart'));
    }

    /**
     * Add product to cart.
     */
    public function add(Request $request, $product)
    {
        $productModel = ($product instanceof Product)
            ? $product
            : Product::where('id', $product)->orWhere('slug', $product)->firstOrFail();

        $quantity = max(1, (int)$request->input('quantity', 1));
        $effectivePrice = $productModel->discounted_price;

        $cart = CartService::getCart();

        $existingItem = $cart->items()->where('product_id', $productModel->id)->first();

        if ($existingItem) {
            $newQty = $existingItem->quantity + $quantity;
            if ($newQty > $productModel->quantity) {
                return back()->with('error', "Only {$productModel->quantity} units available in stock.");
            }
            $existingItem->update(['quantity' => $newQty]);
        } else {
            if ($quantity > $productModel->quantity) {
                return back()->with('error', "Only {$productModel->quantity} units available in stock.");
            }
            $cart->items()->create([
                'product_id' => $productModel->id,
                'quantity' => $quantity,
                'price' => $effectivePrice,
            ]);
        }

        return back()->with('success', "{$productModel->name} added to your cart!");
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, CartItem $item)
    {
        $quantity = max(1, (int)$request->quantity);

        if ($quantity > $item->product->quantity) {
            return back()->with('error', "Only {$item->product->quantity} units available in stock.");
        }

        $item->update(['quantity' => $quantity]);

        return back()->with('success', 'Cart updated successfully.');
    }

    /**
     * Remove item from cart.
     */
    public function remove(CartItem $item)
    {
        $item->delete();
        return back()->with('success', 'Item removed from cart.');
    }

    /**
     * Apply coupon promo code to cart or checkout.
     */
    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string',
        ]);

        $coupon = Coupon::where('code', trim($request->coupon_code))->where('status', true)->first();

        if (!$coupon) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'Invalid or inactive coupon code.'], 422);
            }
            return back()->with('error', 'Invalid or expired coupon code.');
        }

        if ($coupon->start_date && now()->lt($coupon->start_date)) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'This coupon is not yet active.'], 422);
            }
            return back()->with('error', 'This coupon is not yet active.');
        }

        if ($coupon->end_date && now()->gt($coupon->end_date)) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'This coupon has expired.'], 422);
            }
            return back()->with('error', 'This coupon has expired.');
        }

        $cart = CartService::getCart();
        $subtotal = $cart->subtotal;

        if ($coupon->min_purchase && $subtotal < $coupon->min_purchase) {
            $msg = 'Minimum purchase of ' . format_currency($coupon->min_purchase) . ' required to use this coupon.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        $discount = 0;
        if ($coupon->discount_type === 'percent') {
            $discount = ($subtotal * $coupon->discount_value) / 100;
            if ($coupon->max_discount && $discount > $coupon->max_discount) {
                $discount = $coupon->max_discount;
            }
        } else {
            $discount = $coupon->discount_value;
        }

        $discountAmount = min($subtotal, round($discount, 2));

        $cart->update([
            'coupon_code' => $coupon->code,
            'discount_amount' => $discountAmount,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status'          => 'success',
                'message'         => "Coupon '{$coupon->code}' applied successfully!",
                'coupon_code'     => $coupon->code,
                'discount_amount' => $discountAmount,
            ]);
        }

        return back()->with('success', "Coupon '{$coupon->code}' applied successfully!");
    }

    /**
     * Remove applied coupon promo code.
     */
    public function removeCoupon(Request $request)
    {
        $cart = CartService::getCart();
        $cart->update([
            'coupon_code' => null,
            'discount_amount' => 0,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Coupon removed successfully.',
            ]);
        }

        return back()->with('info', 'Coupon removed successfully.');
    }
}

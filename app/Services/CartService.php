<?php

namespace App\Services;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    /**
     * Get or create active cart for user or guest session.
     */
    public static function getCart(): Cart
    {
        $userId = Auth::id();
        $cartId = Session::get('cart_id');

        if ($userId) {
            $cart = Cart::firstOrCreate(['user_id' => $userId]);

            // Merge guest session cart if exists
            if ($cartId && $cartId !== $cart->id) {
                $guestCart = Cart::find($cartId);
                if ($guestCart) {
                    foreach ($guestCart->items as $item) {
                        $existingItem = $cart->items()->where('product_id', $item->product_id)->first();
                        if ($existingItem) {
                            $existingItem->update(['quantity' => $existingItem->quantity + $item->quantity]);
                        } else {
                            $cart->items()->create([
                                'product_id' => $item->product_id,
                                'quantity' => $item->quantity,
                                'price' => $item->price,
                            ]);
                        }
                    }
                    $guestCart->delete();
                }
                Session::forget('cart_id');
            }
            return $cart->load('items.product');
        }

        // Guest Session Cart
        if ($cartId) {
            $cart = Cart::find($cartId);
            if ($cart) {
                return $cart->load('items.product');
            }
        }

        $cart = Cart::create(['session_id' => Session::getId()]);
        Session::put('cart_id', $cart->id);
        return $cart->load('items.product');
    }

    /**
     * Get active cart count for badges.
     */
    public static function getCartCount(): int
    {
        $cart = self::getCart();
        return $cart->total_items;
    }
}

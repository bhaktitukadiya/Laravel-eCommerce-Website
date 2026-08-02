<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SiteSetting;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = CartService::getCart();
        
        if ($cart->items->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Your shopping cart is empty.');
        }

        $upiQrEnabled = SiteSetting::get('upi_qr_enabled', '1');
        return view('frontend.checkout.index', compact('cart', 'upiQrEnabled'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_email' => 'required|email|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string|max:100',
            'shipping_state' => 'nullable|string|max:100',
            'shipping_zip' => 'nullable|string|max:20',
            'payment_method' => 'required|in:upi_qr,cod,stripe',
        ]);

        $cart = CartService::getCart();

        if ($cart->items->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Your shopping cart is empty.');
        }

        $subtotal = $cart->subtotal;
        $discountAmount = $cart->discount_amount;
        $shippingCost = $subtotal > 500 ? 0.00 : 15.00;
        $grandTotal = max(0, $subtotal - $discountAmount + $shippingCost);

        $orderNumber = 'ORD-' . date('Y') . '-' . strtoupper(Str::random(6));

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => auth()->id(),
            'subtotal' => $subtotal,
            'coupon_code' => $cart->coupon_code,
            'discount_amount' => $discountAmount,
            'shipping_cost' => $shippingCost,
            'grand_total' => $grandTotal,
            'payment_method' => $request->payment_method,
            'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'pending',
            'order_status' => 'pending',
            'shipping_name' => $request->shipping_name,
            'shipping_email' => $request->shipping_email,
            'shipping_phone' => $request->shipping_phone,
            'shipping_address' => $request->shipping_address,
            'shipping_city' => $request->shipping_city,
            'shipping_state' => $request->shipping_state,
            'shipping_zip' => $request->shipping_zip,
            'shipping_country' => 'India',
            'notes' => $request->notes,
        ]);

        foreach ($cart->items as $cartItem) {
            $order->items()->create([
                'product_id' => $cartItem->product_id,
                'product_name' => $cartItem->product->name,
                'price' => $cartItem->price,
                'quantity' => $cartItem->quantity,
                'total' => $cartItem->subtotal,
            ]);

            // Reduce product stock quantity
            if ($cartItem->product) {
                $cartItem->product->decrement('quantity', $cartItem->quantity);
            }
        }

        // Clear active cart items
        $cart->items()->delete();
        $cart->update(['coupon_code' => null, 'discount_amount' => 0]);

        if ($request->payment_method === 'upi_qr') {
            return redirect()->route('payment.upi.show', $order->id);
        }

        return redirect()->route('checkout.success', $order->id)->with('success', 'Order placed successfully!');
    }

    public function success(Order $order)
    {
        $order->load('items');
        return view('frontend.checkout.success', compact('order'));
    }
}

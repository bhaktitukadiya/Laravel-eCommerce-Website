<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $upiQrEnabled = SiteSetting::get('upi_qr_enabled', '1');
        return view('frontend.checkout.index', compact('upiQrEnabled'));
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

        // Demo sample checkout items or cart session
        $sampleProduct = Product::first();
        $subtotal = $sampleProduct ? $sampleProduct->price : 100.00;
        $shippingCost = 10.00;
        $grandTotal = $subtotal + $shippingCost;

        $orderNumber = 'ORD-' . date('Y') . '-' . strtoupper(Str::random(6));

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => auth()->id(),
            'subtotal' => $subtotal,
            'discount_amount' => 0,
            'shipping_cost' => $shippingCost,
            'grand_total' => $grandTotal,
            'payment_method' => $request->payment_method,
            'payment_status' => 'pending',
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

        if ($sampleProduct) {
            $order->items()->create([
                'product_id' => $sampleProduct->id,
                'product_name' => $sampleProduct->name,
                'price' => $sampleProduct->price,
                'quantity' => 1,
                'total' => $sampleProduct->price,
            ]);
        }

        // If customer selects UPI QR Payment, redirect directly to UPI QR payment screen
        if ($request->payment_method === 'upi_qr') {
            return redirect()->route('payment.upi.show', $order->id);
        }

        return redirect()->route('checkout.success', $order->id)->with('success', 'Order placed successfully via Cash on Delivery!');
    }

    public function success(Order $order)
    {
        return view('frontend.checkout.success', compact('order'));
    }
}

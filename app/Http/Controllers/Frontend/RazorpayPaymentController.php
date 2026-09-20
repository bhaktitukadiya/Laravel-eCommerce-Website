<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SiteSetting;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RazorpayPaymentController extends Controller
{
    /**
     * Get Razorpay API client using .env configuration or SiteSetting.
     */
    protected function getRazorpayApi(): mixed
    {
        if (!class_exists(\Razorpay\Api\Api::class)) {
            $razorpaySdkPath = base_path('vendor/razorpay/razorpay/Razorpay.php');
            if (file_exists($razorpaySdkPath)) {
                require_once $razorpaySdkPath;
            }
        }

        $keyId = config('services.razorpay.key') ?: SiteSetting::get('razorpay_key_id', env('RAZORPAY_KEY'));
        $keySecret = config('services.razorpay.secret') ?: SiteSetting::get('razorpay_key_secret', env('RAZORPAY_SECRET'));

        if (!empty($keyId) && !empty($keySecret) && class_exists(\Razorpay\Api\Api::class)) {
            return new \Razorpay\Api\Api($keyId, $keySecret);
        }

        return null;
    }

    /**
     * Display Razorpay & UPI payment checkout screen.
     */
    public function show(Order $order)
    {
        if ($order->payment_status === 'paid') {
            return redirect()->route('checkout.success', $order->id)->with('info', 'This order has already been paid.');
        }

        $keyId = config('services.razorpay.key') ?: SiteSetting::get('razorpay_key_id', env('RAZORPAY_KEY', 'rzp_test_YourRazorpayKey'));
        $currency = SiteSetting::get('razorpay_currency', 'INR');
        $themeColor = SiteSetting::get('razorpay_theme_color', '#111827');
        $siteName = SiteSetting::get('site_name', 'The Hanger');

        // Amount in sub-units (paise for INR)
        $amountInPaise = (int) round($order->grand_total * 100);

        // UPI Intent & QR Code parameters
        $upiId = SiteSetting::get('upi_id', 'tukadiyabhakti233@oksbi');
        $merchantName = SiteSetting::get('upi_merchant_name', $siteName);
        $amountFormatted = number_format($order->grand_total, 2, '.', '');
        $note = "Order " . $order->order_number;
        
        $upiIntentUrl = "upi://pay?pa=" . urlencode($upiId) 
            . "&pn=" . urlencode($merchantName) 
            . "&am=" . $amountFormatted 
            . "&tn=" . urlencode($note) 
            . "&tr=" . urlencode($order->order_number) 
            . "&cu=INR";

        $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=250x250&margin=8&data=" . urlencode($upiIntentUrl);

        $razorpayOrderId = '';

        // Create Razorpay Server Order using SDK if available
        try {
            $api = $this->getRazorpayApi();
            if ($api) {
                $razorpayOrder = $api->order->create([
                    'receipt'         => $order->order_number,
                    'amount'          => $amountInPaise,
                    'currency'        => $currency,
                    'payment_capture' => 1,
                    'notes'           => [
                        'order_id'       => (string) $order->id,
                        'order_number'   => (string) $order->order_number,
                        'customer_name'  => (string) $order->shipping_name,
                        'customer_email' => (string) $order->shipping_email,
                    ],
                ]);
                $razorpayOrderId = $razorpayOrder['id'] ?? '';
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Razorpay order creation: ' . $e->getMessage());
        }

        return view('frontend.payment.razorpay', compact(
            'order',
            'keyId',
            'currency',
            'themeColor',
            'siteName',
            'amountInPaise',
            'razorpayOrderId',
            'upiId',
            'merchantName',
            'upiIntentUrl',
            'qrCodeUrl'
        ));
    }

    /**
     * Handle Razorpay payment callback verification.
     */
    public function callback(Request $request, Order $order)
    {
        $razorpayPaymentId = $request->input('razorpay_payment_id');
        $razorpayOrderId = $request->input('razorpay_order_id', '');
        $razorpaySignature = $request->input('razorpay_signature', '');

        if (!$razorpayPaymentId) {
            return redirect()->route('payment.razorpay.show', $order->id)
                ->with('error', 'Payment could not be completed. Please try again.');
        }

        $keySecret = config('services.razorpay.secret') ?: SiteSetting::get('razorpay_key_secret', env('RAZORPAY_SECRET', ''));

        $verified = false;
        try {
            $api = $this->getRazorpayApi();
            if ($api && !empty($razorpayOrderId) && !empty($razorpaySignature)) {
                $attributes = [
                    'razorpay_order_id'   => $razorpayOrderId,
                    'razorpay_payment_id' => $razorpayPaymentId,
                    'razorpay_signature'  => $razorpaySignature,
                ];
                $api->utility->verifyPaymentSignature($attributes);
                $verified = true;
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::info('SDK signature verification notice: ' . $e->getMessage());
        }

        if (!$verified && !empty($keySecret) && !empty($razorpayOrderId) && !empty($razorpaySignature)) {
            $expectedSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $keySecret);
            if (hash_equals($expectedSignature, $razorpaySignature)) {
                $verified = true;
            } else {
                return redirect()->route('payment.razorpay.show', $order->id)
                    ->with('error', 'Payment signature verification failed. Please contact support if amount was deducted.');
            }
        }

        // Mark Order as Paid and Processing
        $order->update([
            'payment_status' => 'paid',
            'order_status'   => 'processing',
            'transaction_id' => $razorpayPaymentId,
            'payment_method' => 'razorpay',
        ]);

        // Clear active cart session
        try {
            $cart = CartService::getCart();
            $cart->items()->delete();
            $cart->update(['coupon_code' => null, 'discount_amount' => 0]);
        } catch (\Throwable $e) {
            // Cart already cleared
        }

        return redirect()->route('checkout.success', $order->id)
            ->with('success', 'Payment of ' . format_currency($order->grand_total) . ' received successfully via Razorpay / UPI!');
    }
}

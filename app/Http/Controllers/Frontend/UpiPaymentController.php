<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class UpiPaymentController extends Controller
{
    /**
     * Display dynamic UPI QR Code payment screen for an order.
     */
    public function show(Order $order)
    {
        $upiId = SiteSetting::get('upi_id', 'tukadiyabhakti233@oksbi');
        $merchantName = SiteSetting::get('upi_merchant_name', 'My Online Store');
        $instructions = SiteSetting::get('upi_instructions', 'Scan the QR code using Google Pay, PhonePe, Paytm, or BHIM. Enter your 12-digit UPI UTR Transaction Reference ID below to confirm.');
        $qrEnabled = SiteSetting::get('upi_qr_enabled', '1');

        // Build standard UPI Intent URI: upi://pay?pa={upi_id}&pn={name}&am={amount}&tn={order_no}&tr={order_no}&cu=INR
        $amount = number_format($order->grand_total, 2, '.', '');
        $note = "Order " . $order->order_number;
        
        $upiIntentUrl = "upi://pay?pa=" . urlencode($upiId) 
            . "&pn=" . urlencode($merchantName) 
            . "&am=" . $amount 
            . "&tn=" . urlencode($note) 
            . "&tr=" . urlencode($order->order_number) 
            . "&cu=INR";

        // Generate dynamic QR Code image URL via free QR generator API
        $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=280x280&margin=10&data=" . urlencode($upiIntentUrl);

        return view('frontend.payment.upi_qr', compact(
            'order', 
            'upiId', 
            'merchantName', 
            'instructions', 
            'upiIntentUrl', 
            'qrCodeUrl',
            'qrEnabled'
        ));
    }

    /**
     * Confirm UPI payment by submitting 12-digit UTR reference ID.
     */
    public function confirm(Request $request, Order $order)
    {
        $request->validate([
            'upi_utr' => 'required|string|min:10|max:20',
        ], [
            'upi_utr.required' => 'Please enter your 12-digit UPI Transaction / UTR Reference ID.',
            'upi_utr.min' => 'The UPI UTR Number must be at least 10 characters long.',
        ]);

        $order->update([
            'payment_method' => 'upi_qr',
            'transaction_id' => $request->upi_utr,
            'upi_utr' => $request->upi_utr,
            'payment_status' => 'pending',
        ]);

        return redirect()->route('payment.upi.show', $order->id)->with('success', 'UPI Payment reference submitted successfully! Admin will verify your payment of $' . number_format($order->grand_total, 2) . ' shortly.');
    }
}

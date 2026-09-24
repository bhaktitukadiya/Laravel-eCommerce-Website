<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class PaymentSettingController extends Controller
{
    /**
     * Display payment settings page (Razorpay & UPI QR).
     */
    public function index()
    {
        // Razorpay Settings
        $razorpayStatus = SiteSetting::get('razorpay_status', '1');
        $razorpayKeyId = SiteSetting::get('razorpay_key_id', 'rzp_test_YourRazorpayKey');
        $razorpayKeySecret = SiteSetting::get('razorpay_key_secret', 'YourRazorpaySecretKey');
        $razorpayCurrency = SiteSetting::get('razorpay_currency', 'INR');
        $razorpayThemeColor = SiteSetting::get('razorpay_theme_color', '#111827');

        // UPI QR Settings
        $upiId = SiteSetting::get('upi_id', 'tukadiyabhakti233@oksbi');
        $merchantName = SiteSetting::get('upi_merchant_name', 'YourWish');
        $instructions = SiteSetting::get('upi_instructions', 'Scan the QR code using Google Pay, PhonePe, Paytm, or BHIM. Enter your 12-digit UPI UTR Transaction Reference ID below to confirm.');
        $qrEnabled = SiteSetting::get('upi_qr_enabled', '1');

        return view('admin.settings.payment', compact(
            'razorpayStatus',
            'razorpayKeyId',
            'razorpayKeySecret',
            'razorpayCurrency',
            'razorpayThemeColor',
            'upiId',
            'merchantName',
            'instructions',
            'qrEnabled'
        ));
    }

    /**
     * Update payment gateway settings.
     */
    public function update(Request $request)
    {
        $request->validate([
            // Razorpay Validation
            'razorpay_status'     => 'nullable|in:0,1',
            'razorpay_key_id'     => 'nullable|string|max:255',
            'razorpay_key_secret' => 'nullable|string|max:255',
            'razorpay_currency'   => 'nullable|string|max:10',
            'razorpay_theme_color'=> 'nullable|string|max:20',

            // UPI Validation
            'upi_id'              => 'nullable|string|max:100',
            'upi_merchant_name'   => 'nullable|string|max:100',
            'upi_instructions'    => 'nullable|string',
            'upi_qr_enabled'      => 'nullable|in:0,1',
        ]);

        // Save Razorpay Settings
        if ($request->has('razorpay_status')) {
            SiteSetting::set('razorpay_status', $request->razorpay_status);
        }
        if ($request->has('razorpay_key_id')) {
            SiteSetting::set('razorpay_key_id', trim($request->razorpay_key_id ?? ''));
        }
        if ($request->has('razorpay_key_secret')) {
            SiteSetting::set('razorpay_key_secret', trim($request->razorpay_key_secret ?? ''));
        }
        if ($request->has('razorpay_currency')) {
            SiteSetting::set('razorpay_currency', strtoupper(trim($request->razorpay_currency ?? 'INR')));
        }
        if ($request->has('razorpay_theme_color')) {
            SiteSetting::set('razorpay_theme_color', trim($request->razorpay_theme_color ?? '#111827'));
        }

        // Save UPI Settings
        if ($request->has('upi_id')) {
            SiteSetting::set('upi_id', trim($request->upi_id ?? ''));
        }
        if ($request->has('upi_merchant_name')) {
            SiteSetting::set('upi_merchant_name', trim($request->upi_merchant_name ?? ''));
        }
        if ($request->has('upi_instructions')) {
            SiteSetting::set('upi_instructions', trim($request->upi_instructions ?? ''));
        }
        if ($request->has('upi_qr_enabled')) {
            SiteSetting::set('upi_qr_enabled', $request->upi_qr_enabled);
        }

        return back()->with('success', 'Payment Gateway settings updated successfully.');
    }
}

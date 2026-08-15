<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class PaymentSettingController extends Controller
{
    public function index()
    {
        $upiId = SiteSetting::get('upi_id', 'tukadiyabhakti233@oksbi');
        $merchantName = SiteSetting::get('upi_merchant_name', 'My Store');
        $instructions = SiteSetting::get('upi_instructions', 'Scan the QR code using Google Pay, PhonePe, Paytm, or BHIM. Enter your 12-digit UPI UTR Transaction Reference ID below to confirm.');
        $qrEnabled = SiteSetting::get('upi_qr_enabled', '1');

        return view('admin.settings.payment', compact('upiId', 'merchantName', 'instructions', 'qrEnabled'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'upi_id' => 'required|string|max:100',
            'upi_merchant_name' => 'required|string|max:100',
            'upi_instructions' => 'nullable|string',
            'upi_qr_enabled' => 'required|in:0,1',
        ]);

        SiteSetting::set('upi_id', $request->upi_id);
        SiteSetting::set('upi_merchant_name', $request->upi_merchant_name);
        SiteSetting::set('upi_instructions', $request->upi_instructions);
        SiteSetting::set('upi_qr_enabled', $request->upi_qr_enabled);

        return back()->with('success', 'UPI Payment Gateway settings updated successfully.');
    }
}

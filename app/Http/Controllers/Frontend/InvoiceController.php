<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /**
     * Display printable & downloadable GST Tax Invoice.
     */
    public function show(Order $order)
    {
        // 1. Authorization: Allow authenticated customer (or admin)
        if (Auth::check()) {
            $user = Auth::user();
            $isAdmin = $user->hasRole('admin') || ($user->role ?? '') === 'admin';
            if (!$isAdmin && $order->user_id !== $user->id && $order->shipping_email !== $user->email) {
                abort(403, 'Unauthorized to view this invoice.');
            }
        }

        $order->load(['user', 'items.product']);

        // 2. Company / Seller GST Information
        $seller = [
            'name'          => SiteSetting::get('company_legal_name', SiteSetting::get('site_name', 'YourWish Luxury Ecommerce Lifestyle')),
            'trade_name'    => SiteSetting::get('site_name', 'YourWish'),
            'gstin'         => SiteSetting::get('company_gstin', '24AAACT1234F1Z5'),
            'pan'           => SiteSetting::get('company_pan', 'AAACT1234F'),
            'address'       => SiteSetting::get('site_address', 'Bhod Patiya, Porbandar'),
            'city'          => SiteSetting::get('company_city', 'Porbandar'),
            'state'         => SiteSetting::get('company_state', 'Gujarat'),
            'state_code'    => SiteSetting::get('company_state_code', '24'),
            'email'         => SiteSetting::get('site_email', 'tukadiyabhakti233@gmail.com'),
            'phone'         => SiteSetting::get('site_phone', '+91 98765 43210'),
            'cin'           => SiteSetting::get('company_cin', 'U52100GJ2026PTC123456'),
        ];

        // 3. GST Calculation & Interstate Determination
        $defaultGstRate = (float) SiteSetting::get('default_gst_rate', 18); // Default 18% GST
        
        $customerState = trim($order->shipping_state ?: $order->shipping_city);
        $sellerState = trim($seller['state']);

        // Check if intra-state (same state -> CGST + SGST) or inter-state (different state -> IGST)
        $isIntraState = empty($customerState) || strcasecmp($customerState, $sellerState) === 0;

        $itemsBreakdown = [];
        $totalTaxableAmount = 0;
        $totalCgst = 0;
        $totalSgst = 0;
        $totalIgst = 0;

        foreach ($order->items as $idx => $item) {
            $grossAmount = (float) $item->total;
            $gstRate = $defaultGstRate; // 18%
            
            // Taxable Amount (excluding GST from inclusive selling price)
            $taxableValue = round($grossAmount / (1 + ($gstRate / 100)), 2);
            $taxAmount = round($grossAmount - $taxableValue, 2);

            $cgstAmount = 0;
            $sgstAmount = 0;
            $igstAmount = 0;

            if ($isIntraState) {
                $cgstRate = $gstRate / 2;
                $sgstRate = $gstRate / 2;
                $cgstAmount = round($taxAmount / 2, 2);
                $sgstAmount = round($taxAmount - $cgstAmount, 2);
                $totalCgst += $cgstAmount;
                $totalSgst += $sgstAmount;
            } else {
                $igstAmount = $taxAmount;
                $totalIgst += $igstAmount;
            }

            $totalTaxableAmount += $taxableValue;

            $itemsBreakdown[] = [
                'sr_no'         => $idx + 1,
                'name'          => $item->product_name,
                'sku'           => $item->product->sku ?? ('SKU-' . $item->product_id),
                'hsn_code'      => $item->product->hsn_code ?? '6203', // Standard Apparel HSN code
                'qty'           => $item->quantity,
                'unit_price'    => round($item->price / (1 + ($gstRate / 100)), 2),
                'taxable_value' => $taxableValue,
                'gst_rate'      => $gstRate,
                'cgst_amount'   => $cgstAmount,
                'sgst_amount'   => $sgstAmount,
                'igst_amount'   => $igstAmount,
                'total_amount'  => $grossAmount,
            ];
        }

        $totalGst = $isIntraState ? ($totalCgst + $totalSgst) : $totalIgst;

        // Convert Grand Total to Words
        $amountInWords = $this->numberToWords((int) round($order->grand_total)) . ' Rupees Only';

        $invoiceNo = 'INV-' . date('Y', strtotime($order->created_at)) . '-' . str_pad($order->id, 5, '0', STR_PAD_LEFT);

        return view('frontend.account.invoice', compact(
            'order',
            'seller',
            'invoiceNo',
            'isIntraState',
            'itemsBreakdown',
            'totalTaxableAmount',
            'totalCgst',
            'totalSgst',
            'totalIgst',
            'totalGst',
            'defaultGstRate',
            'amountInWords'
        ));
    }

    /**
     * Indian numbering system convert amount to words.
     */
    protected function numberToWords(int $number): string
    {
        $words = [
            0 => 'Zero', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four',
            5 => 'Five', 6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
            10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
            15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen', 19 => 'Nineteen',
            20 => 'Twenty', 30 => 'Thirty', 40 => 'Forty', 50 => 'Fifty',
            60 => 'Sixty', 70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
        ];

        if ($number < 20) {
            return $words[$number];
        }

        if ($number < 100) {
            return $words[10 * (int)($number / 10)] . ($number % 10 ? ' ' . $words[$number % 10] : '');
        }

        if ($number < 1000) {
            return $words[(int)($number / 100)] . ' Hundred' . ($number % 100 ? ' and ' . $this->numberToWords($number % 100) : '');
        }

        if ($number < 100000) {
            return $this->numberToWords((int)($number / 1000)) . ' Thousand' . ($number % 1000 ? ' ' . $this->numberToWords($number % 1000) : '');
        }

        if ($number < 10000000) {
            return $this->numberToWords((int)($number / 100000)) . ' Lakh' . ($number % 100000 ? ' ' . $this->numberToWords($number % 100000) : '');
        }

        return $this->numberToWords((int)($number / 10000000)) . ' Crore' . ($number % 10000000 ? ' ' . $this->numberToWords($number % 10000000) : '');
    }
}

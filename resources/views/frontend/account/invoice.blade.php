<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GST Tax Invoice - {{ $invoiceNo }} - {{ $seller['trade_name'] }}</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
            font-size: 13px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .th-serif {
            font-family: 'Playfair Display', serif;
        }
        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }
        .invoice-container {
            max-width: 900px;
            margin: 30px auto;
            background: #ffffff;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08);
            border-radius: 8px;
            overflow: hidden;
        }
        .invoice-header-bar {
            background: #111827;
            color: #ffffff;
            padding: 24px 32px;
        }
        .invoice-body {
            padding: 32px;
        }
        .table-gst th {
            background-color: #f9fafb !important;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
            color: #374151;
            border-bottom: 2px solid #e5e7eb;
            padding: 10px 8px;
        }
        .table-gst td {
            padding: 10px 8px;
            vertical-align: middle;
            font-size: 12px;
            border-color: #f3f4f6;
        }
        .badge-gst {
            font-size: 10px;
            padding: 3px 8px;
            font-weight: 600;
            background: #eef2ff;
            color: #4338ca;
            border: 1px solid #c7d2fe;
            border-radius: 4px;
        }
        .summary-card {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 16px;
        }
        
        @media print {
            body {
                background: #ffffff !important;
                font-size: 11px !important;
            }
            .no-print {
                display: none !important;
            }
            .invoice-container {
                box-shadow: none !important;
                margin: 0 !important;
                max-width: 100% !important;
                border-radius: 0 !important;
            }
            .invoice-header-bar {
                background: #111827 !important;
                -webkit-print-color-adjust: exact;
            }
            .invoice-body {
                padding: 15px !important;
            }
            @page {
                size: A4;
                margin: 10mm;
            }
        }
    </style>
</head>
<body>

<!-- Top Floating Action Bar -->
<div class="container py-3 no-print" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center bg-white p-3 rounded-3 shadow-sm border">
        <div>
            <a href="{{ url()->previous() ?: route('customer.orders') }}" class="btn btn-outline-secondary btn-sm px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Back
            </a>
            <span class="ms-3 fw-bold text-dark">GST Tax Invoice: {{ $invoiceNo }}</span>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-dark btn-sm px-4 fw-bold shadow-sm">
                <i class="fa-solid fa-print me-2 text-warning"></i> Print / Save as PDF
            </button>
        </div>
    </div>
</div>

<div class="invoice-container">
    <!-- Invoice Header Bar -->
    <div class="invoice-header-bar">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <h2 class="th-serif fw-bold mb-1 tracking-wider">{{ $seller['trade_name'] }}</h2>
                <div class="small text-white-50">{{ $seller['name'] }}</div>
                <div class="small text-white-50">{{ $seller['address'] }}, {{ $seller['city'] }}, {{ $seller['state'] }} - {{ $seller['state_code'] }}</div>
                <div class="small mt-1 text-white-50">
                    <span class="text-white fw-bold">GSTIN:</span> {{ $seller['gstin'] }} &nbsp;|&nbsp;
                    <span class="text-white fw-bold">PAN:</span> {{ $seller['pan'] }}
                </div>
            </div>
            <div class="text-md-end">
                <span class="badge bg-warning text-dark px-3 py-1 text-uppercase fw-bold mb-2 d-inline-block" style="letter-spacing: 0.1em; font-size: 11px;">
                    TAX INVOICE
                </span>
                <div class="small text-white-50">Original for Recipient</div>
                <div class="fs-5 fw-bold font-mono text-white mt-1">{{ $invoiceNo }}</div>
                <div class="small text-white-50">Date: {{ date('d M, Y', strtotime($order->created_at)) }}</div>
            </div>
        </div>
    </div>

    <!-- Invoice Body -->
    <div class="invoice-body">
        <!-- Order & Customer Details Grid -->
        <div class="row g-4 mb-4 pb-3 border-bottom">
            <!-- Buyer Details -->
            <div class="col-6">
                <div class="text-uppercase text-muted fw-bold small mb-2" style="letter-spacing: 0.05em;">Billed To / Shipped To:</div>
                <h6 class="fw-bold text-dark mb-1">{{ $order->shipping_name }}</h6>
                <div class="text-secondary small">{{ $order->shipping_address }}</div>
                <div class="text-secondary small">{{ $order->shipping_city }}{{ $order->shipping_state ? ', ' . $order->shipping_state : '' }}{{ $order->shipping_zip ? ' - ' . $order->shipping_zip : '' }}</div>
                <div class="text-secondary small mt-1"><i class="fa-solid fa-phone me-1 text-muted"></i> {{ $order->shipping_phone }}</div>
                <div class="text-secondary small"><i class="fa-solid fa-envelope me-1 text-muted"></i> {{ $order->shipping_email }}</div>
                <div class="mt-2">
                    <span class="badge-gst">Place of Supply: {{ $order->shipping_state ?: $seller['state'] }} ({{ $isIntraState ? $seller['state_code'] : 'Inter-State' }})</span>
                </div>
            </div>

            <!-- Invoice & Payment Metadata -->
            <div class="col-6 text-end">
                <div class="text-uppercase text-muted fw-bold small mb-2" style="letter-spacing: 0.05em;">Order & Payment Info:</div>
                <div class="small mb-1">
                    <span class="text-muted">Order Number:</span>
                    <strong class="font-mono text-dark">{{ $order->order_number }}</strong>
                </div>
                <div class="small mb-1">
                    <span class="text-muted">Order Date:</span>
                    <span class="text-dark">{{ $order->created_at->format('d/m/Y h:i A') }}</span>
                </div>
                <div class="small mb-1">
                    <span class="text-muted">Payment Method:</span>
                    <span class="badge bg-light text-dark border px-2 py-1 text-uppercase fw-semibold">{{ strtoupper(str_replace('_', ' ', $order->payment_method ?? 'COD')) }}</span>
                </div>
                <div class="small mb-1">
                    <span class="text-muted">Payment Status:</span>
                    <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success text-white' : 'bg-warning text-dark' }} px-2 py-1 text-uppercase">
                        {{ strtoupper($order->payment_status ?? 'PENDING') }}
                    </span>
                </div>
                @if($order->transaction_id)
                    <div class="small">
                        <span class="text-muted">Txn / Ref ID:</span>
                        <span class="font-mono text-dark fw-bold">{{ $order->transaction_id }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Itemized GST Product Table -->
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-gst mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 40px;">#</th>
                        <th>Item Description</th>
                        <th class="text-center" style="width: 70px;">HSN</th>
                        <th class="text-center" style="width: 50px;">Qty</th>
                        <th class="text-end" style="width: 90px;">Taxable Rate</th>
                        <th class="text-end" style="width: 90px;">Taxable Value</th>
                        @if($isIntraState)
                            <th class="text-end" style="width: 80px;">CGST ({{ $defaultGstRate/2 }}%)</th>
                            <th class="text-end" style="width: 80px;">SGST ({{ $defaultGstRate/2 }}%)</th>
                        @else
                            <th class="text-end" style="width: 100px;">IGST ({{ $defaultGstRate }}%)</th>
                        @endif
                        <th class="text-end" style="width: 100px;">Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($itemsBreakdown as $row)
                        <tr>
                            <td class="text-center font-mono text-muted">{{ $row['sr_no'] }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $row['name'] }}</div>
                                <small class="text-muted font-mono">{{ $row['sku'] }}</small>
                            </td>
                            <td class="text-center font-mono small">{{ $row['hsn_code'] }}</td>
                            <td class="text-center fw-bold">{{ $row['qty'] }}</td>
                            <td class="text-end font-mono">{{ format_currency($row['unit_price']) }}</td>
                            <td class="text-end font-mono">{{ format_currency($row['taxable_value']) }}</td>
                            @if($isIntraState)
                                <td class="text-end font-mono text-secondary">{{ format_currency($row['cgst_amount']) }}</td>
                                <td class="text-end font-mono text-secondary">{{ format_currency($row['sgst_amount']) }}</td>
                            @else
                                <td class="text-end font-mono text-secondary">{{ format_currency($row['igst_amount']) }}</td>
                            @endif
                            <td class="text-end font-mono fw-bold text-dark">{{ format_currency($row['total_amount']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Tax Summary & Calculation Breakdown -->
        <div class="row g-4 mb-4">
            <!-- Left: GST Summary Table & Amount in Words -->
            <div class="col-lg-7">
                <div class="summary-card mb-3">
                    <h6 class="fw-bold text-dark mb-2" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em;">
                        <i class="fa-solid fa-receipt me-1 text-primary"></i> GST Tax Summary
                    </h6>
                    <table class="table table-sm table-borderless small mb-0">
                        <thead>
                            <tr class="border-bottom text-muted">
                                <th>Tax Type</th>
                                <th class="text-center">Rate</th>
                                <th class="text-end">Taxable Amount</th>
                                <th class="text-end">Tax Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($isIntraState)
                                <tr>
                                    <td>Central GST (CGST)</td>
                                    <td class="text-center font-mono">{{ $defaultGstRate/2 }}%</td>
                                    <td class="text-end font-mono">{{ format_currency($totalTaxableAmount) }}</td>
                                    <td class="text-end font-mono fw-semibold">{{ format_currency($totalCgst) }}</td>
                                </tr>
                                <tr>
                                    <td>State GST (SGST)</td>
                                    <td class="text-center font-mono">{{ $defaultGstRate/2 }}%</td>
                                    <td class="text-end font-mono">{{ format_currency($totalTaxableAmount) }}</td>
                                    <td class="text-end font-mono fw-semibold">{{ format_currency($totalSgst) }}</td>
                                </tr>
                            @else
                                <tr>
                                    <td>Integrated GST (IGST)</td>
                                    <td class="text-center font-mono">{{ $defaultGstRate }}%</td>
                                    <td class="text-end font-mono">{{ format_currency($totalTaxableAmount) }}</td>
                                    <td class="text-end font-mono fw-semibold">{{ format_currency($totalIgst) }}</td>
                                </tr>
                            @endif
                            <tr class="border-top fw-bold text-dark">
                                <td colspan="3">Total Tax Amount:</td>
                                <td class="text-end font-mono">{{ format_currency($totalGst) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Amount in Words -->
                <div class="p-2 border rounded bg-light small">
                    <span class="text-muted fw-bold">Amount in Words:</span>
                    <div class="fw-semibold text-dark fst-italic mt-1">
                        <i class="fa-solid fa-quote-left text-muted me-1 small"></i> {{ $amountInWords }} <i class="fa-solid fa-quote-right text-muted ms-1 small"></i>
                    </div>
                </div>
            </div>

            <!-- Right: Final Order Totals -->
            <div class="col-lg-5">
                <div class="bg-light p-3 rounded border">
                    <div class="d-flex justify-content-between text-muted small mb-2">
                        <span>Taxable Subtotal:</span>
                        <span class="font-mono text-dark">{{ format_currency($totalTaxableAmount) }}</span>
                    </div>
                    <div class="d-flex justify-content-between text-muted small mb-2">
                        <span>Total GST (Included):</span>
                        <span class="font-mono text-dark">+ {{ format_currency($totalGst) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="d-flex justify-content-between text-success small mb-2">
                            <span>Coupon Discount:</span>
                            <span class="font-mono">- {{ format_currency($order->discount_amount) }}</span>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between text-muted small mb-2">
                        <span>Shipping & Handling:</span>
                        <span class="font-mono text-dark">{{ $order->shipping_cost > 0 ? format_currency($order->shipping_cost) : 'FREE' }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
                        <span class="fw-bold fs-6 text-dark">Total Amount:</span>
                        <span class="fw-bold fs-5 font-mono text-dark">{{ format_currency($order->grand_total) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer / Declaration & Signatory -->
        <div class="pt-3 border-top mt-4">
            <div class="row align-items-end">
                <div class="col-8">
                    <div class="small fw-bold text-dark mb-1">Terms & Conditions:</div>
                    <ul class="text-muted small ps-3 mb-0" style="font-size: 11px;">
                        <li>Goods sold are covered under 14 days return & exchange policy.</li>
                        <li>This is a computer generated invoice and requires no physical signature under IT Act 2000.</li>
                        <li>Subject to Porbandar, Gujarat jurisdiction.</li>
                    </ul>
                </div>
                <div class="col-4 text-center">
                    <div class="text-muted small mb-4">For <strong>{{ $seller['name'] }}</strong></div>
                    <div class="pt-3 border-top border-dark d-inline-block px-4">
                        <small class="fw-bold text-dark d-block">Authorized Signatory</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>

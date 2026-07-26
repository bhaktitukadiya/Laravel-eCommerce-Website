<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed - #{{ $order->order_number }}</title>
    <!-- CoreUI 5 & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.0.2/dist/css/coreui.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 bg-light py-4">

<div class="container" style="max-width: 580px;">
    <div class="card shadow-lg border-0 text-center rounded-4 overflow-hidden">
        <div class="card-header bg-success text-white py-4">
            <i class="fa fa-circle-check fs-1 mb-2"></i>
            <h4 class="fw-bold mb-1">Order Successfully Placed!</h4>
            <p class="mb-0 small opacity-75">Thank you for your order. We are preparing it for shipment.</p>
        </div>
        <div class="card-body p-4 text-start">
            <div class="p-3 bg-light rounded border mb-3 d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem;">Order Reference</small>
                    <span class="fw-bold font-monospace text-dark fs-5">#{{ $order->order_number }}</span>
                </div>
                <div class="text-end">
                    <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem;">Grand Total</small>
                    <span class="fw-bold text-success fs-5">${{ number_format($order->grand_total, 2) }}</span>
                </div>
            </div>

            @if($order->payment_method === 'upi_qr' && $order->upi_utr)
                <div class="alert alert-info border mb-3">
                    <i class="fa fa-info-circle me-1"></i> UPI Payment UTR Ref: <strong>{{ $order->upi_utr }}</strong> (Status: <code>{{ ucfirst($order->payment_status) }}</code>)
                </div>
            @endif

            <div class="mb-3">
                <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem;">Shipping Address</small>
                <div class="text-dark small">
                    <strong>{{ $order->shipping_name }}</strong><br>
                    {{ $order->shipping_address }}, {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}<br>
                    <i class="fa fa-phone text-muted me-1"></i>{{ $order->shipping_phone }}
                </div>
            </div>

            <div class="d-grid gap-2 mt-4">
                <a href="/" class="btn btn-primary font-weight-bold py-2"><i class="fa fa-shop me-1"></i> Continue Shopping</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>

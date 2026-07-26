<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Place Order</title>
    <!-- CoreUI 5 & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.0.2/dist/css/coreui.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Inter', sans-serif; }
        .payment-option-card {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
        }
        .payment-option-card:hover {
            border-color: #0d6efd;
            background-color: #f8f9fa;
        }
        .payment-option-card.active {
            border-color: #0d6efd;
            background-color: #f0f7ff;
        }
    </style>
</head>
<body class="py-5">

<div class="container" style="max-width: 960px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark mb-0"><i class="fa fa-bag-shopping text-primary me-2"></i>Checkout</h3>
        <a href="/" class="btn btn-outline-secondary btn-sm"><i class="fa fa-arrow-left me-1"></i> Return to Store</a>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf

        <div class="row g-4">
            <!-- Left: Shipping Address Form -->
            <div class="col-md-7">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-truck me-2 text-primary"></i>Shipping Details</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="shipping_name" class="form-label font-weight-bold small">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="shipping_name" id="shipping_name" class="form-control" value="{{ old('shipping_name', auth()->user()?->name ?? 'John Doe') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="shipping_email" class="form-label font-weight-bold small">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="shipping_email" id="shipping_email" class="form-control" value="{{ old('shipping_email', auth()->user()?->email ?? 'john@example.com') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="shipping_phone" class="form-label font-weight-bold small">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" name="shipping_phone" id="shipping_phone" class="form-control" value="{{ old('shipping_phone', auth()->user()?->phone ?? '+91 9876543210') }}" required>
                            </div>

                            <div class="col-md-12">
                                <label for="shipping_address" class="form-label font-weight-bold small">Street Address <span class="text-danger">*</span></label>
                                <input type="text" name="shipping_address" id="shipping_address" class="form-control" placeholder="House no, street name, area" value="{{ old('shipping_address', '123 Tech Park') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="shipping_city" class="form-label font-weight-bold small">City <span class="text-danger">*</span></label>
                                <input type="text" name="shipping_city" id="shipping_city" class="form-control" value="{{ old('shipping_city', 'Mumbai') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="shipping_zip" class="form-label font-weight-bold small">PIN Code / ZIP</label>
                                <input type="text" name="shipping_zip" id="shipping_zip" class="form-control" value="{{ old('shipping_zip', '400001') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Method Selector -->
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-wallet me-2 text-primary"></i>Select Payment Method</h5>
                    </div>
                    <div class="card-body p-4">
                        @if($upiQrEnabled == '1')
                            <!-- Free UPI QR Option -->
                            <div class="payment-option-card mb-3 active" onclick="selectPayment('upi_qr')">
                                <div class="form-check d-flex align-items-center justify-content-between">
                                    <div>
                                        <input class="form-check-input me-2" type="radio" name="payment_method" id="pay_upi_qr" value="upi_qr" checked>
                                        <label class="form-check-label fw-bold text-dark mb-0" for="pay_upi_qr">
                                            <i class="fa fa-qrcode text-primary me-2"></i>UPI QR Code Payment
                                        </label>
                                        <div class="small text-muted ms-4">Scan QR code using GPay, PhonePe, Paytm, BHIM (Zero Fee)</div>
                                    </div>
                                    <span class="badge bg-success">100% Free</span>
                                </div>
                            </div>
                        @endif

                        <!-- COD Option -->
                        <div class="payment-option-card mb-3" onclick="selectPayment('cod')">
                            <div class="form-check d-flex align-items-center justify-content-between">
                                <div>
                                    <input class="form-check-input me-2" type="radio" name="payment_method" id="pay_cod" value="cod">
                                    <label class="form-check-label fw-bold text-dark mb-0" for="pay_cod">
                                        <i class="fa fa-money-bill-wave text-success me-2"></i>Cash on Delivery (COD)
                                    </label>
                                    <div class="small text-muted ms-4">Pay in cash when your order arrives</div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Option -->
                        <div class="payment-option-card" onclick="selectPayment('stripe')">
                            <div class="form-check d-flex align-items-center justify-content-between">
                                <div>
                                    <input class="form-check-input me-2" type="radio" name="payment_method" id="pay_stripe" value="stripe">
                                    <label class="form-check-label fw-bold text-dark mb-0" for="pay_stripe">
                                        <i class="fa fa-credit-card text-info me-2"></i>Credit / Debit Card (Stripe)
                                    </label>
                                    <div class="small text-muted ms-4">Pay securely using Visa, Mastercard, AMEX</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Order Summary -->
            <div class="col-md-5">
                <div class="card shadow-sm border-0 position-sticky" style="top: 20px;">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-receipt me-2 text-primary"></i>Order Summary</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-bold">$100.00</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Shipping Fee</span>
                            <span class="fw-bold">$10.00</span>
                        </div>
                        <hr class="my-3">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold text-dark fs-5">Total Amount</span>
                            <span class="fw-bold text-success fs-4">$110.00</span>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-3 font-weight-bold shadow-sm">
                            <i class="fa fa-lock me-2"></i>Place Order & Continue to Payment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function selectPayment(val) {
    document.querySelectorAll('.payment-option-card').forEach(card => card.classList.remove('active'));
    var radio = document.querySelector('input[name="payment_method"][value="' + val + '"]');
    if(radio) {
        radio.checked = true;
        radio.closest('.payment-option-card').classList.add('active');
    }
}
</script>

</body>
</html>

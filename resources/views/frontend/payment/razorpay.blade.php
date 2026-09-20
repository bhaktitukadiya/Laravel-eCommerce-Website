@extends('frontend.layouts.master')

@section('title', 'Pay for Order #' . $order->order_number . ' - ' . ($siteName ?? 'The Hanger'))

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <!-- Header -->
                <div class="card-header bg-dark text-white p-4 text-center">
                    <div class="mb-2">
                        <span class="badge bg-success text-white px-3 py-1 text-uppercase fw-bold" style="letter-spacing: 0.08em;">
                            <i class="fa-solid fa-qrcode me-1"></i> Instant UPI & Razorpay Checkout
                        </span>
                    </div>
                    <h4 class="th-serif fw-bold mb-1">Complete Your Payment</h4>
                    <p class="text-white-50 small mb-0">Order Reference: <strong>{{ $order->order_number }}</strong></p>
                </div>

                <div class="card-body p-4 text-center">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-2 text-start mb-4" role="alert">
                            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show rounded-2 text-start mb-4" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Order Summary Box -->
                    <div class="bg-light p-3 rounded-2 border text-start mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                            <span class="text-muted small">Total Payable Amount:</span>
                            <span class="fs-4 fw-bold th-serif text-dark">{{ format_currency($order->grand_total) }}</span>
                        </div>
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span>Customer Name:</span>
                            <span class="fw-semibold text-dark">{{ $order->shipping_name }}</span>
                        </div>
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span>Email:</span>
                            <span class="text-dark">{{ $order->shipping_email }}</span>
                        </div>
                        <div class="d-flex justify-content-between small text-muted">
                            <span>Phone:</span>
                            <span class="text-dark">{{ $order->shipping_phone }}</span>
                        </div>
                    </div>

                    <!-- Direct UPI QR Code & App Section -->
                    <div class="p-3 mb-4 rounded-3 border bg-white text-center shadow-sm">
                        <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                            <span class="fw-bold text-dark small"><i class="fa-solid fa-qrcode text-primary me-1"></i> Scan & Pay with Any UPI App</span>
                            <span class="badge bg-success text-white small">Zero Extra Fee</span>
                        </div>

                        <!-- Local High-Reliability QR Code Canvas Container -->
                        <div class="my-3 d-inline-block p-3 border rounded-3 bg-light" style="box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                            <div id="localUpiQr" class="d-flex justify-content-center align-items-center" style="width: 200px; height: 200px;">
                                <!-- Fallback SVG / Image dynamically created by JS -->
                            </div>
                        </div>

                        <div class="small text-muted mb-3">
                            <i class="fa-solid fa-mobile-screen me-1 text-primary"></i> Supports <strong>Google Pay</strong>, <strong>PhonePe</strong>, <strong>Paytm</strong>, <strong>BHIM</strong>, <strong>Cred</strong>
                        </div>

                        <!-- Payable UPI ID Copy Box -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase d-block mb-1" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                Merchant UPI ID (VPA):
                            </label>
                            <div class="input-group input-group-sm mx-auto" style="max-width: 320px;">
                                <input type="text" id="upiVpaInput" class="form-control text-center font-monospace fw-bold bg-light" value="{{ $upiId }}" readonly>
                                <button class="btn btn-dark" type="button" onclick="copyUpiVpa()">
                                    <i class="fa-solid fa-copy me-1"></i> Copy
                                </button>
                            </div>
                            <small id="copySuccessMsg" class="text-success small fw-bold mt-1 d-none"><i class="fa-solid fa-check me-1"></i>UPI ID copied to clipboard!</small>
                        </div>

                        <!-- Mobile Intent Direct Link -->
                        <div class="d-grid mb-2">
                            <a href="{{ $upiIntentUrl }}" class="btn btn-outline-primary btn-sm py-2 fw-bold rounded-2">
                                <i class="fa-solid fa-mobile-screen me-1"></i> Open Directly in UPI App (GPay / PhonePe)
                            </a>
                        </div>
                    </div>

                    <!-- Step 2: Confirm Payment with 12-Digit UTR -->
                    <div class="p-3 mb-4 rounded-3 border bg-light text-start">
                        <h6 class="fw-bold text-dark mb-1"><i class="fa-solid fa-receipt text-primary me-2"></i>Confirm UPI Payment</h6>
                        <p class="text-muted small mb-3">After scanning and paying in your UPI App, enter the 12-digit UTR reference number from your receipt below:</p>

                        <form action="{{ route('payment.upi.confirm', $order->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="upi_utr" class="form-label small fw-bold text-dark">UPI Transaction / UTR Ref ID <span class="text-danger">*</span></label>
                                <input type="text" name="upi_utr" id="upi_utr" class="form-control font-monospace @error('upi_utr') is-invalid @enderror" placeholder="e.g. 320491827491" value="{{ old('upi_utr', $order->upi_utr) }}" required maxlength="20">
                                @error('upi_utr')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-success w-100 py-2 fw-bold text-white shadow-sm">
                                <i class="fa-solid fa-circle-check me-1"></i> Submit UPI Reference & Confirm
                            </button>
                        </form>
                    </div>

                    <div class="d-flex align-items-center my-4">
                        <hr class="flex-grow-1">
                        <span class="px-3 text-muted small fw-bold text-uppercase">OR Pay with Cards / NetBanking</span>
                        <hr class="flex-grow-1">
                    </div>

                    <!-- Razorpay Cards & NetBanking Trigger Button -->
                    <div class="mb-3">
                        <button type="button" id="rzp-pay-button" class="btn btn-dark w-100 py-3 fw-bold fs-6 rounded-2 shadow-sm">
                            <i class="fa-solid fa-credit-card me-2 text-warning"></i> Pay with Razorpay (Cards, NetBanking)
                        </button>
                    </div>

                    <!-- Hidden Form for Submitting Razorpay Response -->
                    <form action="{{ route('payment.razorpay.callback', $order->id) }}" method="POST" id="razorpayCallbackForm" style="display: none;">
                        @csrf
                        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
                        <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
                    </form>

                    <div class="pt-3 border-top mt-4 d-flex justify-content-between align-items-center">
                        <a href="{{ route('customer.orders') }}" class="text-muted small text-decoration-none">
                            <i class="fa-solid fa-arrow-left me-1"></i> Pay Later in My Orders
                        </a>
                        <img src="https://badges.razorpay.com/badge-dark.png" alt="Razorpay Secured" style="height: 28px;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Embedded Zero-Dependency High Performance QR Code Engine -->
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<!-- Razorpay Standard Checkout Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const upiUri = {!! json_encode($upiIntentUrl) !!};
    const qrContainer = document.getElementById('localUpiQr');

    // 1. Render Local Canvas / SVG QR Code
    function renderQr() {
        if (typeof QRCode !== 'undefined' && QRCode.toCanvas) {
            const canvas = document.createElement('canvas');
            QRCode.toCanvas(canvas, upiUri, {
                width: 200,
                margin: 1,
                color: {
                    dark: '#111827',
                    light: '#ffffff'
                }
            }, function(error) {
                if (!error) {
                    qrContainer.innerHTML = '';
                    qrContainer.appendChild(canvas);
                } else {
                    renderFallbackImg();
                }
            });
        } else {
            renderFallbackImg();
        }
    }

    function renderFallbackImg() {
        qrContainer.innerHTML = '<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=8&data=' + encodeURIComponent(upiUri) + '" alt="UPI QR" class="img-fluid rounded" style="width: 200px; height: 200px;">';
    }

    renderQr();

    // 2. Razorpay Options (Triggered only when clicking "Pay with Razorpay" button)
    const options = {
        "key": "{{ $keyId }}",
        "amount": "{{ $amountInPaise }}",
        "currency": "{{ $currency }}",
        @if(!empty($razorpayOrderId))
        "order_id": "{{ $razorpayOrderId }}",
        @endif
        "name": "{{ $siteName }}",
        "description": "Payment for Order #{{ $order->order_number }}",
        "image": "{{ asset('admin/img/logo.png') }}",
        "prefill": {
            "name": "{{ addslashes($order->shipping_name) }}",
            "email": "{{ addslashes($order->shipping_email) }}",
            "contact": "{{ addslashes($order->shipping_phone) }}"
        },
        "notes": {
            "order_number": "{{ $order->order_number }}",
            "customer_email": "{{ $order->shipping_email }}"
        },
        "theme": {
            "color": "{{ $themeColor ?? '#111827' }}"
        },
        "handler": function (response) {
            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id || '';
            document.getElementById('razorpay_order_id').value = response.razorpay_order_id || '';
            document.getElementById('razorpay_signature').value = response.razorpay_signature || '';
            
            const payBtn = document.getElementById('rzp-pay-button');
            if (payBtn) {
                payBtn.disabled = true;
                payBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Verifying Payment...';
            }

            document.getElementById('razorpayCallbackForm').submit();
        },
        "modal": {
            "ondismiss": function() {
                console.log('Razorpay modal dismissed.');
            }
        }
    };

    let rzpInstance = null;
    try {
        rzpInstance = new Razorpay(options);
    } catch (e) {
        console.log('Razorpay initialization notice:', e);
    }

    const rzpBtn = document.getElementById('rzp-pay-button');
    if (rzpBtn) {
        rzpBtn.onclick = function(e) {
            e.preventDefault();
            if (rzpInstance) {
                rzpInstance.open();
            } else {
                new Razorpay(options).open();
            }
        };
    }
});

function copyUpiVpa() {
    const input = document.getElementById('upiVpaInput');
    input.select();
    input.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(input.value);
    
    const msg = document.getElementById('copySuccessMsg');
    msg.classList.remove('d-none');
    setTimeout(() => msg.classList.add('d-none'), 3000);
}
</script>
@endsection

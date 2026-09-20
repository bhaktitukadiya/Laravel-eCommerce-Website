@extends('frontend.layouts.master')

@section('title', 'UPI QR Payment - Order #' . $order->order_number)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-sm border-0 rounded-3 overflow-hidden">
                <!-- Header -->
                <div class="card-header bg-dark text-white p-4 text-center">
                    <div class="mb-2">
                        <span class="badge bg-success text-white px-3 py-1 text-uppercase fw-bold" style="letter-spacing: 0.08em;">
                            <i class="fa-solid fa-qrcode me-1"></i> Direct UPI Payment (Zero Fee)
                        </span>
                    </div>
                    <h4 class="th-serif fw-bold mb-1">Scan & Pay via UPI</h4>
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
                            <span>Payment Status:</span>
                            <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success text-white' : 'bg-warning text-dark' }} px-2 py-1">
                                {{ strtoupper($order->payment_status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Instant QR Code Canvas Box -->
                    <div class="p-3 mb-4 rounded-3 border bg-white text-center shadow-sm">
                        <div class="d-flex align-items-center justify-content-between mb-2 pb-2 border-bottom">
                            <span class="fw-bold text-dark small"><i class="fa-solid fa-qrcode text-primary me-1"></i> Scan with Any UPI App</span>
                            <span class="badge bg-success text-white small">Instant & Secure</span>
                        </div>

                        <!-- Canvas / SVG Render Container -->
                        <div class="my-3 d-inline-block p-3 border rounded-3 bg-light" style="box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                            <div id="upiQrCodeContainer" class="d-flex justify-content-center align-items-center" style="min-width: 200px; min-height: 200px;"></div>
                        </div>

                        <div class="small text-muted mb-3">
                            <i class="fa-solid fa-mobile-screen me-1 text-primary"></i> Scan QR using Google Pay, PhonePe, Paytm, BHIM, or Cred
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
                            <small id="copySuccessMsg" class="text-success small fw-bold mt-1 d-none"><i class="fa-solid fa-check me-1"></i>UPI ID copied!</small>
                        </div>

                        <!-- Mobile Intent Link -->
                        <div class="d-grid">
                            <a href="{{ $upiIntentUrl }}" class="btn btn-outline-primary btn-sm py-2 fw-bold rounded-2">
                                <i class="fa-solid fa-mobile-screen me-1"></i> Open Directly in UPI App (GPay / PhonePe)
                            </a>
                        </div>
                    </div>

                    <!-- Step 2: Confirm Payment / Submit UTR Reference -->
                    <div class="p-3 mb-4 rounded-3 border bg-light text-start">
                        <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-receipt text-primary me-2"></i>Confirm Payment with 12-Digit UTR</h6>
                        <p class="text-muted small mb-3">{{ $instructions }}</p>

                        <form action="{{ route('payment.upi.confirm', $order->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="upi_utr" class="form-label small fw-bold text-dark">UPI Transaction / UTR Reference Number <span class="text-danger">*</span></label>
                                <input type="text" name="upi_utr" id="upi_utr" class="form-control font-monospace @error('upi_utr') is-invalid @enderror" placeholder="e.g. 320491827491" value="{{ old('upi_utr', $order->upi_utr) }}" required maxlength="20">
                                <small class="text-muted">You will find this 12-digit number in your GPay / PhonePe / Paytm payment receipt.</small>
                                @error('upi_utr')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-dark w-100 py-2 fw-bold text-white shadow-sm">
                                <i class="fa-solid fa-circle-check me-1 text-success"></i> Submit Payment Reference
                            </button>
                        </form>
                    </div>

                    <!-- Tax Invoice & Order History Links -->
                    <div class="pt-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <a href="{{ route('customer.orders') }}" class="text-muted small text-decoration-none">
                            <i class="fa-solid fa-arrow-left me-1"></i> My Orders
                        </a>
                        <a href="{{ route('customer.orders.invoice', $order->id) }}" target="_blank" class="btn btn-outline-dark btn-sm fw-semibold">
                            <i class="fa-solid fa-file-invoice me-1 text-primary"></i> View Tax Invoice
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Standalone High Performance Client-Side QR Generator (Zero Network Failures) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const upiUri = {!! json_encode($upiIntentUrl) !!};
    const container = document.getElementById('upiQrCodeContainer');

    if (typeof QRCode !== 'undefined') {
        new QRCode(container, {
            text: upiUri,
            width: 200,
            height: 200,
            colorDark: "#111827",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.M
        });
    } else {
        // Fallback to dynamic image
        container.innerHTML = '<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=8&data=' + encodeURIComponent(upiUri) + '" alt="UPI QR" class="img-fluid rounded">';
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

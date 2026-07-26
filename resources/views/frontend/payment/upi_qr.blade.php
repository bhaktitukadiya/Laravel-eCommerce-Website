<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPI QR Payment - Order #{{ $order->order_number }}</title>
    <!-- CoreUI 5 & Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.0.2/dist/css/coreui.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Inter', sans-serif;
        }
        .payment-card {
            max-width: 520px;
            border-radius: 16px;
            overflow: hidden;
        }
        .qr-wrapper {
            background: #ffffff;
            border: 2px dashed #0d6efd;
            border-radius: 16px;
            padding: 15px;
            display: inline-block;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.08);
        }
        .upi-badge {
            background: linear-gradient(135deg, #11998e, #38ef7d);
            color: white;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 py-4">

<div class="container">
    <div class="card payment-card shadow-lg mx-auto border-0">
        <!-- Header -->
        <div class="card-header bg-primary text-white text-center py-3">
            <h5 class="mb-1 font-weight-bold"><i class="fa fa-qrcode me-2"></i>UPI QR Code Payment</h5>
            <span class="upi-badge small"><i class="fa fa-shield-halved me-1"></i>100% Free & Zero Transaction Fee</span>
        </div>

        <div class="card-body p-4 text-center">
            @if(session('success'))
                <div class="alert alert-success text-start mb-3">
                    <i class="fa fa-circle-check me-1"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger text-start mb-3">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Order Summary Pill -->
            <div class="bg-light p-3 rounded-3 mb-4 d-flex justify-content-between align-items-center border">
                <div class="text-start">
                    <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem;">Order Reference</small>
                    <span class="fw-bold text-dark fs-6">#{{ $order->order_number }}</span>
                </div>
                <div class="text-end">
                    <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem;">Amount Due</small>
                    <span class="fw-bold text-success fs-5">${{ number_format($order->grand_total, 2) }}</span>
                </div>
            </div>

            <!-- Dynamic QR Code Card -->
            <div class="qr-wrapper mb-3">
                <img src="{{ $qrCodeUrl }}" alt="UPI QR Code" class="img-fluid rounded" style="width: 240px; height: 240px;">
                <div class="mt-2 text-muted small"><i class="fa fa-scan me-1 text-primary"></i>Scan with Google Pay, PhonePe, Paytm, BHIM</div>
            </div>

            <!-- UPI ID & Copy Action -->
            <div class="mb-4">
                <small class="text-muted d-block mb-1 font-weight-bold">Payable UPI VPA ID:</small>
                <div class="input-group input-group-sm max-w-300 mx-auto" style="max-width: 320px;">
                    <input type="text" id="upiIdInput" class="form-control text-center font-monospace fw-bold bg-white" value="{{ $upiId }}" readonly>
                    <button class="btn btn-outline-primary" type="button" onclick="copyUpiId()">
                        <i class="fa fa-copy me-1"></i> Copy
                    </button>
                </div>
                <small id="copyMessage" class="text-success small fw-bold mt-1 d-none"><i class="fa fa-check me-1"></i>UPI ID Copied to Clipboard!</small>
            </div>

            <!-- Deep Link Button for Mobile Apps -->
            <div class="d-grid mb-4">
                <a href="{{ $upiIntentUrl }}" class="btn btn-outline-primary py-2 rounded-pill fw-bold">
                    <i class="fa fa-mobile-screen me-2"></i>Pay via Mobile UPI App (GPay / PhonePe)
                </a>
            </div>

            <hr class="my-4">

            <!-- Instructions & UTR Submission Form -->
            <div class="text-start">
                <h6 class="fw-bold text-dark mb-2"><i class="fa fa-receipt me-2 text-primary"></i>Step 2: Confirm Payment UTR</h6>
                <p class="text-muted small mb-3">{{ $instructions }}</p>

                <form action="{{ route('payment.upi.confirm', $order->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="upi_utr" class="form-label font-weight-bold small text-dark">Enter 12-Digit UPI Transaction / UTR Ref ID <span class="text-danger">*</span></label>
                        <input type="text" name="upi_utr" id="upi_utr" class="form-control font-monospace @error('upi_utr') is-invalid @enderror" placeholder="e.g. 320491827491" value="{{ old('upi_utr') }}" required maxlength="20">
                        @error('upi_utr')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-2 font-weight-bold text-white shadow-sm">
                        <i class="fa fa-check-circle me-1"></i> Submit Payment Reference
                    </button>
                </form>
            </div>
        </div>

        <div class="card-footer bg-light text-center py-2 text-muted small border-0">
            <i class="fa fa-lock me-1"></i> Secure End-to-End Encrypted UPI Transaction
        </div>
    </div>
</div>

<script>
function copyUpiId() {
    var copyText = document.getElementById("upiIdInput");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(copyText.value);
    
    var msg = document.getElementById("copyMessage");
    msg.classList.remove("d-none");
    setTimeout(function() {
        msg.classList.add("d-none");
    }, 3000);
}
</script>

</body>
</html>

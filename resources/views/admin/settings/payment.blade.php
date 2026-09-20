@extends('admin.layouts.master')

@section('title', 'Payment Gateway Settings')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold text-dark mb-1"><i class="fa fa-credit-card me-2 text-primary"></i> Payment Gateway Management</h4>
            <p class="text-muted small mb-0">Configure online payment gateways (Razorpay, UPI QR Code) for your store checkout.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4 rounded-2" role="alert">
            <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4 rounded-2" role="alert">
            <ul class="mb-0 small ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('admin.settings.payment.update') }}" method="POST">
        @csrf

        <div class="row g-4">
            <!-- 1. Razorpay Payment Gateway Card -->
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100 rounded-3">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary text-white rounded p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background-color: #0c2340 !important;">
                                <i class="fa fa-bolt fs-5 text-warning"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">Razorpay Payment Gateway</h6>
                                <small class="text-muted">UPI, Cards, NetBanking, Wallets</small>
                            </div>
                        </div>
                        <span class="badge {{ $razorpayStatus == '1' ? 'bg-success text-white' : 'bg-secondary text-white' }} px-2 py-1">
                            {{ $razorpayStatus == '1' ? 'ACTIVE' : 'DISABLED' }}
                        </span>
                    </div>

                    <div class="card-body p-4">
                        <!-- Status Toggle -->
                        <div class="mb-3">
                            <label for="razorpay_status" class="form-label small fw-bold text-uppercase text-muted">Razorpay Gateway Status <span class="text-danger">*</span></label>
                            <select name="razorpay_status" id="razorpay_status" class="form-select @error('razorpay_status') is-invalid @enderror" required>
                                <option value="1" {{ old('razorpay_status', $razorpayStatus) == '1' ? 'selected' : '' }}>Enabled (Accept Razorpay payments at checkout)</option>
                                <option value="0" {{ old('razorpay_status', $razorpayStatus) == '0' ? 'selected' : '' }}>Disabled</option>
                            </select>
                            @error('razorpay_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Key ID -->
                        <div class="mb-3">
                            <label for="razorpay_key_id" class="form-label small fw-bold text-uppercase text-muted">Razorpay Key ID <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa fa-key text-muted"></i></span>
                                <input type="text" name="razorpay_key_id" id="razorpay_key_id" class="form-control font-monospace @error('razorpay_key_id') is-invalid @enderror" value="{{ old('razorpay_key_id', $razorpayKeyId) }}" placeholder="rzp_test_... or rzp_live_...">
                            </div>
                            <small class="text-muted">Find this in your <a href="https://dashboard.razorpay.com/#/app/keys" target="_blank" class="text-primary">Razorpay Dashboard &rarr; Settings &rarr; API Keys</a>.</small>
                            @error('razorpay_key_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Key Secret -->
                        <div class="mb-3">
                            <label for="razorpay_key_secret" class="form-label small fw-bold text-uppercase text-muted">Razorpay Key Secret <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa fa-lock text-muted"></i></span>
                                <input type="password" name="razorpay_key_secret" id="razorpay_key_secret" class="form-control font-monospace @error('razorpay_key_secret') is-invalid @enderror" value="{{ old('razorpay_key_secret', $razorpayKeySecret) }}" placeholder="Enter Razorpay Secret Key">
                                <button type="button" class="btn btn-outline-secondary" onclick="toggleSecretVisibility('razorpay_key_secret', this)">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted">Used to verify payment signatures securely.</small>
                            @error('razorpay_key_secret')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Currency & Theme Color -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="razorpay_currency" class="form-label small fw-bold text-uppercase text-muted">Currency Code</label>
                                <input type="text" name="razorpay_currency" id="razorpay_currency" class="form-control text-uppercase @error('razorpay_currency') is-invalid @enderror" value="{{ old('razorpay_currency', $razorpayCurrency) }}" placeholder="INR">
                                <small class="text-muted">Default: INR (Indian Rupee)</small>
                            </div>
                            <div class="col-md-6">
                                <label for="razorpay_theme_color" class="form-label small fw-bold text-uppercase text-muted">Modal Brand Color</label>
                                <div class="d-flex gap-2 align-items-center">
                                    <input type="color" name="razorpay_theme_color" id="razorpay_theme_color" class="form-control form-control-color" value="{{ old('razorpay_theme_color', $razorpayThemeColor) }}">
                                    <span class="small font-monospace text-muted">{{ old('razorpay_theme_color', $razorpayThemeColor) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Free UPI QR Code Payment Card -->
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100 rounded-3">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-success text-white rounded p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                <i class="fa fa-qrcode fs-5"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">Direct UPI QR Code Payment</h6>
                                <small class="text-muted">Zero Transaction Fees (GPay, PhonePe, Paytm)</small>
                            </div>
                        </div>
                        <span class="badge {{ $qrEnabled == '1' ? 'bg-success text-white' : 'bg-secondary text-white' }} px-2 py-1">
                            {{ $qrEnabled == '1' ? 'ACTIVE' : 'DISABLED' }}
                        </span>
                    </div>

                    <div class="card-body p-4">
                        <!-- Status Toggle -->
                        <div class="mb-3">
                            <label for="upi_qr_enabled" class="form-label small fw-bold text-uppercase text-muted">UPI Gateway Status <span class="text-danger">*</span></label>
                            <select name="upi_qr_enabled" id="upi_qr_enabled" class="form-select @error('upi_qr_enabled') is-invalid @enderror" required>
                                <option value="1" {{ old('upi_qr_enabled', $qrEnabled) == '1' ? 'selected' : '' }}>Enabled (Show UPI QR Code option at checkout)</option>
                                <option value="0" {{ old('upi_qr_enabled', $qrEnabled) == '0' ? 'selected' : '' }}>Disabled</option>
                            </select>
                            @error('upi_qr_enabled')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- UPI ID -->
                        <div class="mb-3">
                            <label for="upi_id" class="form-label small fw-bold text-uppercase text-muted">Merchant UPI VPA Address (ID)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fa fa-at text-muted"></i></span>
                                <input type="text" name="upi_id" id="upi_id" class="form-control font-monospace @error('upi_id') is-invalid @enderror" value="{{ old('upi_id', $upiId) }}" placeholder="e.g. merchant@oksbi or 9876543210@paytm">
                            </div>
                            <small class="text-muted">Your business or personal UPI ID.</small>
                            @error('upi_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Merchant Name -->
                        <div class="mb-3">
                            <label for="upi_merchant_name" class="form-label small fw-bold text-uppercase text-muted">Merchant / Payee Name</label>
                            <input type="text" name="upi_merchant_name" id="upi_merchant_name" class="form-control @error('upi_merchant_name') is-invalid @enderror" value="{{ old('upi_merchant_name', $merchantName) }}" placeholder="e.g. The Hanger Store">
                            <small class="text-muted">Displayed on customer's payment app.</small>
                            @error('upi_merchant_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Payment Instructions -->
                        <div class="mb-3">
                            <label for="upi_instructions" class="form-label small fw-bold text-uppercase text-muted">Customer Instructions</label>
                            <textarea name="upi_instructions" id="upi_instructions" rows="2" class="form-control @error('upi_instructions') is-invalid @enderror" placeholder="Instructions shown on payment screen...">{{ old('upi_instructions', $instructions) }}</textarea>
                            @error('upi_instructions')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Save Button Row -->
            <div class="col-12 text-end">
                <button type="submit" class="btn btn-dark px-5 py-2 fw-semibold">
                    <i class="fa fa-save me-2"></i> Save Payment Settings
                </button>
            </div>
        </div>
    </form>
</div>

<script>
function toggleSecretVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
@endsection

@extends('frontend.layouts.master')

@section('title', 'Secure Checkout - ' . \App\Models\SiteSetting::get('site_name', 'The Hanger'))

@section('content')
<div class="container py-4">
    <!-- Breadcrumbs -->
    <div class="th-breadcrumbs mb-4">
        <a href="{{ route('home') }}">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ route('cart.index') }}">Shopping Bag</a>
        <span class="mx-2">/</span>
        <span class="text-dark">Checkout</span>
    </div>

    <div class="mb-4 pb-3 border-bottom">
        <h1 class="th-serif display-6 fw-bold mb-1">Express Checkout</h1>
        <p class="text-muted small mb-0">Please enter your shipping address and choose a payment method to complete your order.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-0 mb-4" role="alert">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf

        <div class="row g-5">
            <!-- Left: Shipping Address & Payment Selection -->
            <div class="col-lg-7">
                <!-- 1. Shipping Details -->
                <div class="mb-5">
                    <h4 class="th-serif mb-3 pb-2 border-bottom">1. Shipping Information</h4>
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="shipping_name" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="shipping_name" id="shipping_name" class="form-control rounded-0" value="{{ old('shipping_name', auth()->user()?->name ?? '') }}" placeholder="e.g. Alexander Wright" required>
                        </div>

                        <div class="col-md-6">
                            <label for="shipping_email" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="shipping_email" id="shipping_email" class="form-control rounded-0" value="{{ old('shipping_email', auth()->user()?->email ?? '') }}" placeholder="alex@example.com" required>
                        </div>

                        <div class="col-md-6">
                            <label for="shipping_phone" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="shipping_phone" id="shipping_phone" class="form-control rounded-0" value="{{ old('shipping_phone', auth()->user()?->phone ?? '') }}" placeholder="+1 555-0199" required>
                        </div>

                        <div class="col-12">
                            <label for="shipping_address" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Street Address <span class="text-danger">*</span></label>
                            <input type="text" name="shipping_address" id="shipping_address" class="form-control rounded-0" placeholder="Apartment, suite, unit, building, floor, street" value="{{ old('shipping_address', '') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="shipping_city" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">City <span class="text-danger">*</span></label>
                            <input type="text" name="shipping_city" id="shipping_city" class="form-control rounded-0" placeholder="New York" value="{{ old('shipping_city', '') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="shipping_zip" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Postal / ZIP Code</label>
                            <input type="text" name="shipping_zip" id="shipping_zip" class="form-control rounded-0" placeholder="10001" value="{{ old('shipping_zip', '') }}">
                        </div>
                    </div>
                </div>

                <!-- 2. Payment Method Selector -->
                <div class="mb-4">
                    <h4 class="th-serif mb-3 pb-2 border-bottom">2. Payment Method</h4>

                    @if(isset($upiQrEnabled) && $upiQrEnabled == '1')
                        <!-- Free UPI QR Option -->
                        <div class="p-3 border mb-3 cursor-pointer payment-method-card active" onclick="selectPayment('upi_qr')" style="border-color: var(--th-black) !important; background-color: var(--th-gray-bg);">
                            <div class="form-check d-flex align-items-center justify-content-between">
                                <div>
                                    <input class="form-check-input me-2" type="radio" name="payment_method" id="pay_upi_qr" value="upi_qr" checked>
                                    <label class="form-check-label fw-bold text-dark mb-0" for="pay_upi_qr">
                                        <i class="fa fa-qrcode text-success me-2"></i>UPI QR Code Payment
                                    </label>
                                    <div class="small text-muted ms-4">Scan QR code using GPay, PhonePe, Paytm, BHIM (Zero Fee)</div>
                                </div>
                                <span class="badge bg-black text-white rounded-0 px-2 py-1 small">Zero Fee</span>
                            </div>
                        </div>
                    @endif

                    <!-- Card Option -->
                    <div class="p-3 border mb-3 cursor-pointer payment-method-card" onclick="selectPayment('stripe')" style="background-color: var(--th-white);">
                        <div class="form-check d-flex align-items-center justify-content-between">
                            <div>
                                <input class="form-check-input me-2" type="radio" name="payment_method" id="pay_stripe" value="stripe" {{ !isset($upiQrEnabled) || $upiQrEnabled != '1' ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold text-dark mb-0" for="pay_stripe">
                                    <i class="fa-solid fa-credit-card text-dark me-2"></i>Credit / Debit Card (Stripe)
                                </label>
                                <div class="small text-muted ms-4">Pay securely using Visa, Mastercard, American Express</div>
                            </div>
                            <div class="d-flex gap-1 text-muted small">
                                <i class="fab fa-cc-visa fs-5"></i>
                                <i class="fab fa-cc-mastercard fs-5"></i>
                                <i class="fab fa-cc-amex fs-5"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Cash on Delivery Option -->
                    <div class="p-3 border mb-3 cursor-pointer payment-method-card" onclick="selectPayment('cod')" style="background-color: var(--th-white);">
                        <div class="form-check d-flex align-items-center justify-content-between">
                            <div>
                                <input class="form-check-input me-2" type="radio" name="payment_method" id="pay_cod" value="cod">
                                <label class="form-check-label fw-bold text-dark mb-0" for="pay_cod">
                                    <i class="fa-solid fa-truck-ramp-box text-dark me-2"></i>Cash on Delivery (COD)
                                </label>
                                <div class="small text-muted ms-4">Pay with cash when your package arrives at your doorstep</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Order Breakdown & Checkout Submit -->
            <div class="col-lg-5">
                <div class="p-4 border bg-light sticky-top" style="top: 100px;">
                    <h5 class="th-serif mb-4 pb-2 border-bottom">Your Order ({{ $cart->total_items }})</h5>

                    <!-- Products Mini List -->
                    <div class="mb-4 overflow-y-auto pe-1" style="max-height: 240px;">
                        @foreach($cart->items as $item)
                            <div class="d-flex gap-3 pb-3 mb-3 border-bottom align-items-center">
                                @if($item->product && $item->product->image)
                                    <img src="{{ \Illuminate\Support\Str::startsWith($item->product->image, ['http://', 'https://']) ? $item->product->image : asset('storage/' . $item->product->image) }}" style="width: 50px; height: 60px; object-fit: cover; border: 1px solid var(--th-gray-border);" alt="{{ $item->product->name }}">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="width: 50px; height: 60px; border: 1px solid var(--th-gray-border);"><i class="fa fa-image"></i></div>
                                @endif
                                <div class="flex-grow-1">
                                    <div class="fw-semibold text-dark small">{{ $item->product->name ?? 'Product' }}</div>
                                    <small class="text-muted">Qty: {{ $item->quantity }} &times; {{ format_currency($item->price) }}</small>
                                </div>
                                <div class="fw-bold text-dark small">{{ format_currency($item->subtotal) }}</div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Totals Breakdown -->
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Subtotal:</span>
                        <span class="fw-semibold text-dark">{{ format_currency($cart->subtotal) }}</span>
                    </div>

                    @if($cart->discount_amount > 0)
                        <div class="d-flex justify-content-between mb-2 small text-success">
                            <span>Coupon Discount:</span>
                            <span class="fw-bold">-{{ format_currency($cart->discount_amount) }}</span>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between mb-3 small">
                        <span class="text-muted">Shipping Delivery:</span>
                        @if($cart->subtotal >= 500)
                            <span class="fw-bold text-success text-uppercase">FREE</span>
                        @else
                            <span class="fw-bold text-dark">{{ format_currency(15) }}</span>
                        @endif
                    </div>

                    <hr class="my-3">

                    <div class="d-flex justify-content-between align-items-baseline mb-4">
                        <span class="fw-bold text-dark text-uppercase small" style="letter-spacing: 0.08em;">Total Amount:</span>
                        <h3 class="fw-bold th-serif text-dark mb-0">{{ format_currency($cart->total + ($cart->subtotal >= 500 ? 0 : 15)) }}</h3>
                    </div>

                    <button type="submit" class="btn-th-solid w-100 py-3 text-center">
                        <i class="fa-solid fa-lock me-2"></i> Complete Order
                    </button>

                    <div class="text-center mt-3 text-muted small">
                        <i class="fa fa-shield-check text-success me-1"></i> Guaranteed Safe 256-Bit SSL Encrypted
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function selectPayment(val) {
    document.querySelectorAll('.payment-method-card').forEach(card => {
        card.style.borderColor = 'var(--th-gray-border)';
        card.style.backgroundColor = 'var(--th-white)';
    });
    const radio = document.querySelector('input[name="payment_method"][value="' + val + '"]');
    if (radio) {
        radio.checked = true;
        const parentCard = radio.closest('.payment-method-card');
        if (parentCard) {
            parentCard.style.borderColor = 'var(--th-black)';
            parentCard.style.backgroundColor = 'var(--th-gray-bg)';
        }
    }
}
</script>
@endsection

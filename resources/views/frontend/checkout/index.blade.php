@extends('frontend.layouts.master')

@section('title', 'Secure Checkout - ' . \App\Models\SiteSetting::get('site_name', 'The Hanger'))

@section('content')
<div class="container py-4">
    @include('frontend.layouts.breadcrumbs', [
        'items' => [
            'Shop' => route('shop.index'),
            'Shopping Bag' => route('cart.index'),
            'Checkout' => null,
        ]
    ])

    <div class="mb-4 pb-3 border-bottom">
        <h1 class="th-serif display-6 fw-bold mb-1">Express Checkout</h1>
        <p class="text-muted small mb-0">Please review your shipping address and choose a payment method to complete your order.</p>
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

    <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
        @csrf

        <div class="row g-5">
            <!-- Left: Shipping Address & Payment Selection -->
            <div class="col-lg-7">
                <!-- 1. Shipping Details -->
                <div class="mb-5">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom flex-wrap gap-2">
                        <h4 class="th-serif mb-0">1. Shipping Information</h4>
                        @auth
                            <a href="{{ route('customer.addresses.index') }}" target="_blank" class="small text-dark fw-semibold text-decoration-underline">
                                <i class="fa-solid fa-location-dot me-1"></i> Manage Address Book
                            </a>
                        @endauth
                    </div>

                    @if(isset($savedAddresses) && $savedAddresses->isNotEmpty())
                        {{-- Saved Address Cards --}}
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase text-muted mb-2" style="letter-spacing: 0.05em;">
                                Select a Delivery Destination:
                            </label>
                            <div class="row g-3" id="savedAddressSelector">
                                @foreach($savedAddresses as $addr)
                                    @php
                                        $isDef = ($addr->id === ($defaultAddress->id ?? null));
                                        $lbl = strtolower($addr->label ?? 'home');
                                        $iconClass = match($lbl) {
                                            'office' => 'fa-building',
                                            'work' => 'fa-briefcase',
                                            'other' => 'fa-tag',
                                            default => 'fa-house',
                                        };
                                    @endphp
                                    <div class="col-md-6">
                                        <div class="p-3 border rounded-2 h-100 cursor-pointer address-choice-card {{ $isDef ? 'active border-dark shadow-sm bg-light-subtle' : 'border-light-subtle' }}"
                                             style="transition: all 0.2s ease; {{ $isDef ? 'border-width: 2px !important;' : '' }}"
                                             onclick="selectSavedAddress({{ json_encode($addr) }}, this)">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <div class="form-check m-0 d-flex align-items-center gap-2">
                                                    <input class="form-check-input address-radio" type="radio" name="saved_address_id" value="{{ $addr->id }}" id="addr_{{ $addr->id }}" {{ $isDef ? 'checked' : '' }}>
                                                    <span class="badge {{ $isDef ? 'bg-dark text-white' : 'bg-light text-dark border' }} text-uppercase fw-bold px-2 py-1" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                                                        <i class="fa-solid {{ $iconClass }} me-1"></i> {{ ucfirst($addr->label ?? 'Home') }}
                                                    </span>
                                                </div>
                                                @if($addr->is_default)
                                                    <span class="badge bg-success-subtle text-success border border-success" style="font-size: 0.65rem;">
                                                        <i class="fa-solid fa-check me-1"></i> Default
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="ps-4">
                                                <div class="small fw-bold text-dark">{{ $addr->name }}</div>
                                                <div class="small text-muted mb-1"><i class="fa-solid fa-phone me-1"></i> {{ $addr->phone }}</div>
                                                <div class="small text-secondary" style="line-height: 1.4;">
                                                    {{ $addr->address }}, {{ $addr->city }}{{ $addr->state ? ', ' . $addr->state : '' }} {{ $addr->zip }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                {{-- Option to Enter New Address --}}
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-2 h-100 cursor-pointer address-choice-card border-dashed"
                                         style="border-style: dashed !important; transition: all 0.2s ease;"
                                         onclick="selectNewAddress(this)">
                                        <div class="form-check m-0 d-flex align-items-center gap-2">
                                            <input class="form-check-input address-radio" type="radio" name="saved_address_id" value="new" id="addr_new">
                                            <span class="badge bg-light text-dark border text-uppercase fw-bold px-2 py-1" style="font-size: 0.72rem;">
                                                <i class="fa-solid fa-plus me-1"></i> New Address
                                            </span>
                                        </div>
                                        <div class="ps-4 pt-2 small text-muted">
                                            Deliver to a different destination for this order.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Form Fields (Hidden by default when saved address is selected, visible when New Address is selected) --}}
                    <div id="shippingFormFields" class="{{ isset($savedAddresses) && $savedAddresses->isNotEmpty() ? 'mt-4 pt-3 border-top' : '' }}" style="{{ isset($savedAddresses) && $savedAddresses->isNotEmpty() ? 'display: none;' : '' }}">
                        @if(isset($savedAddresses) && $savedAddresses->isNotEmpty())
                            <h6 class="small fw-bold text-uppercase text-muted mb-3" style="letter-spacing: 0.05em;">
                                <i class="fa-solid fa-plus me-1"></i> Enter New Shipping Details:
                            </h6>
                        @endif
                        <div class="row g-3">
                            <!-- Address Title / Type Selector for New Address -->
                            <div class="col-12" id="checkoutAddressTitleWrapper" style="{{ isset($savedAddresses) && $savedAddresses->isNotEmpty() ? 'display: none;' : '' }}">
                                <label class="form-label small fw-semibold text-uppercase d-block mb-2">Address Title / Type</label>
                                <input type="hidden" name="address_label" id="checkout_address_label" value="Home">
                                <div class="d-flex gap-2 flex-wrap">
                                    <button type="button" class="btn btn-dark btn-sm rounded-pill px-3 checkout-type-btn active" data-value="Home">
                                        <i class="fa-solid fa-house me-1"></i> Home
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 checkout-type-btn" data-value="Office">
                                        <i class="fa-solid fa-building me-1"></i> Office
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 checkout-type-btn" data-value="Work">
                                        <i class="fa-solid fa-briefcase me-1"></i> Work
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 checkout-type-btn" data-value="Other">
                                        <i class="fa-solid fa-tag me-1"></i> Other
                                    </button>
                                </div>
                            </div>

                            <!-- Custom Title Textbox for Other Address Type -->
                            <div class="col-12" id="checkoutCustomLabelWrapper" style="display: none;">
                                <label class="form-label small fw-semibold text-uppercase">Specify Title for Other</label>
                                <input type="text" name="custom_address_label" id="checkout_custom_address_label" class="form-control rounded-0" placeholder="e.g. Parents House, Vacation Villa, Warehouse, Studio">
                                <small class="text-muted">Enter a custom nickname for this address.</small>
                            </div>

                            <div class="col-12">
                                <label for="shipping_name" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="shipping_name" id="shipping_name" class="form-control rounded-0" value="{{ old('shipping_name', $defaultAddress->name ?? auth()->user()?->name ?? '') }}" placeholder="e.g. Alexander Wright" required>
                            </div>

                            <div class="col-md-6">
                                <label for="shipping_email" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="shipping_email" id="shipping_email" class="form-control rounded-0" value="{{ old('shipping_email', $defaultAddress->email ?? auth()->user()?->email ?? '') }}" placeholder="alex@example.com" required>
                            </div>

                            <div class="col-md-6">
                                <label for="shipping_phone" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" name="shipping_phone" id="shipping_phone" class="form-control rounded-0" value="{{ old('shipping_phone', $defaultAddress->phone ?? auth()->user()?->phone ?? '') }}" placeholder="+1 555-0199" required>
                            </div>

                            <div class="col-12">
                                <label for="shipping_address" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Street Address <span class="text-danger">*</span></label>
                                <input type="text" name="shipping_address" id="shipping_address" class="form-control rounded-0" placeholder="Apartment, suite, unit, building, floor, street" value="{{ old('shipping_address', $defaultAddress->address ?? '') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="shipping_city" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">City <span class="text-danger">*</span></label>
                                <input type="text" name="shipping_city" id="shipping_city" class="form-control rounded-0" placeholder="New York" value="{{ old('shipping_city', $defaultAddress->city ?? '') }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="shipping_zip" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Postal / ZIP Code</label>
                                <input type="text" name="shipping_zip" id="shipping_zip" class="form-control rounded-0" placeholder="10001" value="{{ old('shipping_zip', $defaultAddress->zip ?? '') }}">
                            </div>

                            @auth
                                <div class="col-12" id="saveNewAddressWrapper" style="{{ isset($savedAddresses) && $savedAddresses->isNotEmpty() ? 'display: none;' : '' }}">
                                    <div class="p-3 bg-light border rounded-2 mt-2">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="save_address" value="1" id="saveAddressCheck" {{ !isset($savedAddresses) || $savedAddresses->isEmpty() ? 'checked' : '' }}>
                                            <label class="form-check-label small fw-semibold text-dark" for="saveAddressCheck">
                                                <i class="fa-solid fa-floppy-disk me-1"></i> Save this address to my address book
                                            </label>
                                        </div>
                                        <div class="form-check ms-3">
                                            <input class="form-check-input" type="checkbox" name="make_default_address" value="1" id="makeDefaultCheck" {{ !isset($savedAddresses) || $savedAddresses->isEmpty() ? 'checked' : '' }}>
                                            <label class="form-check-label small text-muted" for="makeDefaultCheck">
                                                Set as my default shipping destination
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- 2. Payment Method Selector -->
                <div class="mb-4">
                    <h4 class="th-serif mb-3 pb-2 border-bottom">2. Payment Method</h4>

                    @if(isset($razorpayEnabled) && $razorpayEnabled == '1')
                        <!-- Razorpay Payment Option (Recommended) -->
                        <div class="p-3 border mb-3 cursor-pointer payment-method-card active" onclick="selectPayment('razorpay')" style="border-color: var(--th-black) !important; background-color: var(--th-gray-bg);">
                            <div class="form-check d-flex align-items-center justify-content-between">
                                <div>
                                    <input class="form-check-input me-2" type="radio" name="payment_method" id="pay_razorpay" value="razorpay" checked>
                                    <label class="form-check-label fw-bold text-dark mb-0" for="pay_razorpay">
                                        <i class="fa-solid fa-bolt text-warning me-2"></i>Razorpay Secure Checkout
                                    </label>
                                    <div class="small text-muted ms-4">UPI (GPay / PhonePe / Paytm), Cards, NetBanking & Wallets</div>
                                </div>
                                <div class="d-flex gap-1 text-muted small align-items-center">
                                    <span class="badge bg-dark text-white rounded-0 px-2 py-1 small me-1">Instant</span>
                                    <i class="fa-brands fa-cc-visa fs-5"></i>
                                    <i class="fa-brands fa-cc-mastercard fs-5"></i>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(isset($upiQrEnabled) && $upiQrEnabled == '1')
                        <!-- Free UPI QR Option -->
                        <div class="p-3 border mb-3 cursor-pointer payment-method-card" onclick="selectPayment('upi_qr')" style="{{ (!isset($razorpayEnabled) || $razorpayEnabled != '1') ? 'border-color: var(--th-black) !important; background-color: var(--th-gray-bg);' : 'background-color: var(--th-white);' }}">
                            <div class="form-check d-flex align-items-center justify-content-between">
                                <div>
                                    <input class="form-check-input me-2" type="radio" name="payment_method" id="pay_upi_qr" value="upi_qr" {{ (!isset($razorpayEnabled) || $razorpayEnabled != '1') ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold text-dark mb-0" for="pay_upi_qr">
                                        <i class="fa-solid fa-qrcode text-success me-2"></i>Direct UPI QR Code Payment
                                    </label>
                                    <div class="small text-muted ms-4">Scan QR code using GPay, PhonePe, Paytm, BHIM (Zero Fee)</div>
                                </div>
                                <span class="badge bg-black text-white rounded-0 px-2 py-1 small">Zero Fee</span>
                            </div>
                        </div>
                    @endif

                    <!-- Cash on Delivery Option -->
                    <div class="p-3 border mb-3 cursor-pointer payment-method-card" onclick="selectPayment('cod')" style="background-color: var(--th-white);">
                        <div class="form-check d-flex align-items-center justify-content-between">
                            <div>
                                <input class="form-check-input me-2" type="radio" name="payment_method" id="pay_cod" value="cod" {{ (!isset($razorpayEnabled) || $razorpayEnabled != '1') && (!isset($upiQrEnabled) || $upiQrEnabled != '1') ? 'checked' : '' }}>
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
                                    <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="width: 50px; height: 60px; border: 1px solid var(--th-gray-border);"><i class="fa-solid fa-image"></i></div>
                                @endif
                                <div class="flex-grow-1">
                                    <div class="fw-semibold text-dark small">{{ $item->product->name ?? 'Product' }}</div>
                                    <small class="text-muted">Qty: {{ $item->quantity }} &times; {{ format_currency($item->price) }}</small>
                                </div>
                                <div class="fw-bold text-dark small">{{ format_currency($item->subtotal) }}</div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Coupon / Promo Code Box -->
                    <div class="mb-4 pb-3 border-bottom">
                        @if($cart->coupon_code)
                            <div class="p-3 bg-white border border-success rounded-2 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="d-flex align-items-center gap-1">
                                        <i class="fa-solid fa-tag text-success me-1"></i>
                                        <span class="fw-bold text-dark font-monospace">{{ $cart->coupon_code }}</span>
                                    </div>
                                    <small class="text-success fw-semibold">Saved {{ format_currency($cart->discount_amount) }} with promo</small>
                                </div>
                                <button type="button" onclick="removeCheckoutCoupon()" id="btnRemoveCoupon" class="btn btn-outline-danger btn-sm py-1 px-2 rounded-1 small" title="Remove Coupon">
                                    <i class="fa-solid fa-xmark me-1"></i> Remove
                                </button>
                            </div>
                        @else
                            <div>
                                <label for="checkoutCouponInput" class="form-label small fw-bold text-uppercase text-muted d-block mb-1" style="letter-spacing: 0.05em; font-size: 0.75rem;">
                                    <i class="fa-solid fa-ticket text-dark me-1"></i> Have a Promo / Coupon Code?
                                </label>
                                <div class="input-group">
                                    <input type="text" id="checkoutCouponInput" class="form-control text-uppercase font-monospace rounded-0" placeholder="ENTER PROMO CODE" style="letter-spacing: 0.08em; font-size: 0.85rem;" onkeydown="if(event.key === 'Enter'){ event.preventDefault(); applyCheckoutCoupon(); }">
                                    <button type="button" onclick="applyCheckoutCoupon()" id="btnApplyCoupon" class="btn btn-dark rounded-0 px-3 fw-bold small text-uppercase">
                                        Apply
                                    </button>
                                </div>
                                <div id="checkoutCouponMsg" class="small mt-1 d-none"></div>
                            </div>
                        @endif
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
                        <i class="fa-solid fa-shield-check text-success me-1"></i> Guaranteed Safe 256-Bit SSL Encrypted
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Checkout address type pill selector
    document.querySelectorAll('.checkout-type-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const val = this.getAttribute('data-value');
            const input = document.getElementById('checkout_address_label');
            if (input) input.value = val;

            document.querySelectorAll('.checkout-type-btn').forEach(b => {
                b.classList.remove('btn-dark', 'active');
                b.classList.add('btn-outline-secondary');
            });
            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-dark', 'active');

            // Toggle custom label field for Other
            const customWrapper = document.getElementById('checkoutCustomLabelWrapper');
            const customInput = document.getElementById('checkout_custom_address_label');
            if (customWrapper) {
                if (val === 'Other') {
                    customWrapper.style.display = 'block';
                    if (customInput) customInput.focus();
                } else {
                    customWrapper.style.display = 'none';
                    if (customInput) customInput.value = '';
                }
            }
        });
    });
});

function selectSavedAddress(addr, el) {
    // Highlight Card
    document.querySelectorAll('.address-choice-card').forEach(card => {
        card.classList.remove('active', 'border-dark', 'shadow-sm', 'bg-light-subtle');
        card.style.borderWidth = '1px';
    });
    if (el) {
        el.classList.add('active', 'border-dark', 'shadow-sm', 'bg-light-subtle');
        el.style.borderWidth = '2px';
        const radio = el.querySelector('.address-radio');
        if (radio) radio.checked = true;
    }

    // Auto Fill Shipping Details
    document.getElementById('shipping_name').value = addr.name || '';
    document.getElementById('shipping_phone').value = addr.phone || '';
    if (addr.email) {
        document.getElementById('shipping_email').value = addr.email;
    }
    document.getElementById('shipping_address').value = addr.address || '';
    document.getElementById('shipping_city').value = addr.city || '';
    document.getElementById('shipping_zip').value = addr.zip || '';

    // Hide shipping form fields when saved address is selected
    const shippingForm = document.getElementById('shippingFormFields');
    if (shippingForm) shippingForm.style.display = 'none';

    // Hide new address options
    const saveWrapper = document.getElementById('saveNewAddressWrapper');
    if (saveWrapper) saveWrapper.style.display = 'none';

    const titleWrapper = document.getElementById('checkoutAddressTitleWrapper');
    if (titleWrapper) titleWrapper.style.display = 'none';
}

function selectNewAddress(el) {
    // Highlight Card
    document.querySelectorAll('.address-choice-card').forEach(card => {
        card.classList.remove('active', 'border-dark', 'shadow-sm', 'bg-light-subtle');
        card.style.borderWidth = '1px';
    });
    if (el) {
        el.classList.add('active', 'border-dark', 'shadow-sm', 'bg-light-subtle');
        el.style.borderWidth = '2px';
        const radio = el.querySelector('.address-radio');
        if (radio) radio.checked = true;
    }

    // Show shipping form fields for entering new destination
    const shippingForm = document.getElementById('shippingFormFields');
    if (shippingForm) shippingForm.style.display = 'block';

    // Clear / reset shipping address fields for new input
    document.getElementById('shipping_address').value = '';
    document.getElementById('shipping_city').value = '';
    document.getElementById('shipping_zip').value = '';
    document.getElementById('shipping_address').focus();

    // Show new address title pills and save options
    const saveWrapper = document.getElementById('saveNewAddressWrapper');
    if (saveWrapper) saveWrapper.style.display = 'block';

    const titleWrapper = document.getElementById('checkoutAddressTitleWrapper');
    if (titleWrapper) titleWrapper.style.display = 'block';
}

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

function applyCheckoutCoupon() {
    const input = document.getElementById('checkoutCouponInput');
    const msg = document.getElementById('checkoutCouponMsg');
    const btn = document.getElementById('btnApplyCoupon');
    const code = input ? input.value.trim() : '';

    if (!code) {
        if (msg) {
            msg.className = 'small mt-1 text-danger';
            msg.textContent = 'Please enter a coupon code.';
            msg.classList.remove('d-none');
        }
        return;
    }

    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
    }

    fetch('{{ route('checkout.coupon.apply') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ coupon_code: code })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            window.location.reload();
        } else {
            if (msg) {
                msg.className = 'small mt-1 text-danger';
                msg.textContent = data.message || 'Invalid coupon code.';
                msg.classList.remove('d-none');
            }
            if (btn) {
                btn.disabled = false;
                btn.textContent = 'Apply';
            }
        }
    })
    .catch(err => {
        if (msg) {
            msg.className = 'small mt-1 text-danger';
            msg.textContent = 'Could not apply coupon. Please try again.';
            msg.classList.remove('d-none');
        }
        if (btn) {
            btn.disabled = false;
            btn.textContent = 'Apply';
        }
    });
}

function removeCheckoutCoupon() {
    const btn = document.getElementById('btnRemoveCoupon');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
    }

    fetch('{{ route('checkout.coupon.remove') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        window.location.reload();
    })
    .catch(err => {
        window.location.reload();
    });
}
</script>
@endsection

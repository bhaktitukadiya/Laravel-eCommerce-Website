@extends('frontend.layouts.master')

@section('title', 'Shopping Bag - ' . \App\Models\SiteSetting::get('site_name', 'The Hanger'))

@section('content')
<div class="container py-4">
    <!-- Breadcrumbs -->
    <div class="th-breadcrumbs mb-4">
        <a href="{{ route('home') }}">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ route('shop.index') }}">Shop</a>
        <span class="mx-2">/</span>
        <span class="text-dark">Shopping Bag</span>
    </div>

    <div class="d-flex justify-content-between align-items-baseline mb-4 border-bottom pb-3">
        <h1 class="th-serif display-6 fw-bold mb-0">Shopping Bag</h1>
        <span class="text-muted small text-uppercase" style="letter-spacing: 0.1em;">{{ $cart->total_items }} Items</span>
    </div>

    @if(session('success'))
        <div class="alert alert-dark alert-dismissible fade show mb-4 rounded-0" role="alert">
            <i class="fa fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4 rounded-0" role="alert">
            <i class="fa fa-circle-xmark me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($cart->items->count() > 0)
        <!-- Free Shipping Tracker -->
        @php
            $freeThreshold = 500;
            $remaining = max(0, $freeThreshold - ($cart->subtotal ?? 0));
            $pct = min(100, round((($cart->subtotal ?? 0) / $freeThreshold) * 100));
        @endphp
        <div class="th-free-shipping-box mb-4">
            <div class="small fw-semibold">
                @if($remaining <= 0)
                    <i class="fa fa-circle-check text-success me-1"></i> Congratulations! You've unlocked <strong>Free Express Delivery!</strong>
                @else
                    Add <strong>{{ format_currency($remaining) }}</strong> more to unlock <strong>Free Express Shipping</strong>!
                @endif
            </div>
            <div class="th-progress-bar">
                <div class="th-progress-fill" style="width: {{ $pct }}%;"></div>
            </div>
        </div>

        <div class="row g-5">
            <!-- Items Table List -->
            <div class="col-lg-8">
                <div class="table-responsive mb-4">
                    <table class="table align-middle border-bottom">
                        <thead class="bg-light small text-uppercase fw-bold" style="letter-spacing: 0.08em; font-size: 0.72rem;">
                            <tr>
                                <th class="border-0 py-3">Product</th>
                                <th class="border-0 py-3">Price</th>
                                <th class="border-0 py-3">Quantity</th>
                                <th class="border-0 py-3 text-end">Subtotal</th>
                                <th class="border-0 py-3"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart->items as $item)
                                <tr>
                                    <td class="py-4">
                                        <div class="d-flex align-items-center gap-3">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ \Illuminate\Support\Str::startsWith($item->product->image, ['http://', 'https://']) ? $item->product->image : asset('storage/' . $item->product->image) }}" class="border" style="width: 75px; height: 95px; object-fit: cover;">
                                            @else
                                                <div class="bg-light border text-center text-muted d-flex align-items-center justify-content-center" style="width: 75px; height: 95px;"><i class="fa fa-image fs-4"></i></div>
                                            @endif
                                            <div>
                                                <small class="th-card-brand mb-1">{{ $item->product->brand->name ?? 'Collection' }}</small>
                                                <a href="{{ route('shop.show', $item->product_id) }}" class="fw-bold text-dark d-block mb-1 text-decoration-none">{{ $item->product->name ?? 'Product' }}</a>
                                                <small class="text-muted font-monospace">SKU: {{ $item->product->sku ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 fw-semibold text-dark">{{ format_currency($item->price) }}</td>
                                    <td class="py-4">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex border border-dark align-items-center" style="width: 100px;">
                                            @csrf
                                            <input type="number" name="quantity" class="form-control form-control-sm text-center border-0 fw-bold" value="{{ $item->quantity }}" min="1" max="{{ $item->product->quantity ?? 99 }}" onchange="this.form.submit()">
                                        </form>
                                    </td>
                                    <td class="py-4 text-end fw-bold text-dark th-serif fs-5">{{ format_currency($item->subtotal) }}</td>
                                    <td class="py-4 text-end">
                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-link text-muted p-0 hover-opacity" title="Remove Item"><i class="fa-regular fa-trash-can"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('shop.index') }}" class="btn-th-outline btn-th-sm text-decoration-none">
                        &larr; Continue Shopping
                    </a>
                </div>
            </div>

            <!-- Order Summary & Coupons Column -->
            <div class="col-lg-4">
                <!-- Apply Promo Coupon -->
                <div class="p-4 border bg-white mb-4">
                    <h6 class="th-serif mb-3">Promo Voucher</h6>
                    <form action="{{ route('cart.coupon') }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="coupon_code" class="form-control rounded-0 font-monospace text-uppercase" placeholder="Enter coupon code..." value="{{ old('coupon_code', $cart->coupon_code) }}" required style="font-size: 0.85rem;">
                            <button type="submit" class="btn btn-dark rounded-0 px-3 text-uppercase fw-bold" style="letter-spacing: 0.08em; font-size: 0.75rem;">Apply</button>
                        </div>
                    </form>
                    @if($cart->coupon_code)
                        <div class="mt-2 text-success small fw-bold">
                            <i class="fa fa-circle-check me-1"></i> Coupon '{{ $cart->coupon_code }}' applied (Saved {{ format_currency($cart->discount_amount) }})
                        </div>
                    @endif
                </div>

                <!-- Price Summary Box -->
                <div class="p-4 border bg-light">
                    <h5 class="th-serif mb-4 pb-2 border-bottom">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span class="text-muted">Bag Subtotal</span>
                        <span class="fw-bold text-dark">{{ format_currency($cart->subtotal) }}</span>
                    </div>

                    @if($cart->discount_amount > 0)
                        <div class="d-flex justify-content-between mb-2 small text-success">
                            <span>Coupon Discount</span>
                            <span class="fw-bold">-{{ format_currency($cart->discount_amount) }}</span>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between mb-3 small">
                        <span class="text-muted">Estimated Shipping</span>
                        @if($cart->subtotal >= 500)
                            <span class="fw-bold text-success text-uppercase">FREE</span>
                        @else
                            <span class="fw-bold text-dark">{{ format_currency(15) }}</span>
                        @endif
                    </div>

                    <hr class="my-3">

                    <div class="d-flex justify-content-between align-items-baseline mb-4">
                        <span class="fw-bold text-dark text-uppercase small" style="letter-spacing: 0.1em;">Total</span>
                        <h3 class="fw-bold th-serif text-dark mb-0">{{ format_currency($cart->total + ($cart->subtotal >= 500 ? 0 : 15)) }}</h3>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="btn-th-solid w-100 py-3 text-center text-decoration-none">
                        Proceed To Checkout &rarr;
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5 border">
            <i class="fa-solid fa-bag-shopping fs-1 text-muted mb-3 d-block"></i>
            <h3 class="th-serif">Your shopping bag is empty</h3>
            <p class="text-muted small">Discover our curated apparel, footwear, and accessories catalog.</p>
            <a href="{{ route('shop.index') }}" class="btn-th-solid mt-3" style="width: auto;">Explore Shop Catalog</a>
        </div>
    @endif
</div>
@endsection

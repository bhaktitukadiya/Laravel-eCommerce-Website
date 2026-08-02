@extends('frontend.layouts.master')

@section('title', 'Shopping Bag & Cart')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold text-dark mb-4"><i class="fa-solid fa-bag-shopping me-2 text-primary"></i>My Shopping Bag ({{ $cart->total_items }} items)</h3>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="fa fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="fa fa-circle-xmark me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($cart->items->count() > 0)
        <div class="row g-4">
            <!-- Items List -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-3 bg-white mb-4">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th class="text-end">Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if($item->product && $item->product->image)
                                                    <img src="{{ \Illuminate\Support\Str::startsWith($item->product->image, ['http://', 'https://']) ? $item->product->image : asset('storage/' . $item->product->image) }}" class="rounded border p-1" style="width: 65px; height: 65px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded border p-2 text-center text-muted" style="width: 65px; height: 65px;"><i class="fa fa-image mt-2"></i></div>
                                                @endif
                                                <div>
                                                    <a href="{{ route('shop.show', $item->product_id) }}" class="fw-bold text-dark text-decoration-none d-block mb-1">{{ $item->product->name ?? 'Product' }}</a>
                                                    <small class="text-muted font-monospace d-block">SKU: {{ $item->product->sku ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="fw-bold text-dark">{{ format_currency($item->price) }}</td>
                                        <td>
                                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex align-items-center gap-1" style="width: 110px;">
                                                @csrf
                                                <input type="number" name="quantity" class="form-control form-control-sm text-center" value="{{ $item->quantity }}" min="1" max="{{ $item->product->quantity ?? 99 }}" onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        <td class="text-end fw-bold text-dark">{{ format_currency($item->subtotal) }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-link text-danger p-0" title="Remove Item"><i class="fa fa-trash-can"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary font-weight-bold">
                    <i class="fa fa-arrow-left me-1"></i> Continue Shopping
                </a>
            </div>

            <!-- Order Summary & Coupons Column -->
            <div class="col-lg-4">
                <!-- Apply Promo Coupon -->
                <div class="card border-0 shadow-sm p-4 bg-white mb-4">
                    <h6 class="fw-bold text-dark mb-3"><i class="fa fa-ticket me-2 text-primary"></i>Apply Promo Coupon</h6>
                    <form action="{{ route('cart.coupon') }}" method="POST">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="coupon_code" class="form-control font-monospace text-uppercase" placeholder="Enter coupon code..." value="{{ old('coupon_code', $cart->coupon_code) }}" required>
                            <button type="submit" class="btn btn-primary font-weight-bold">Apply</button>
                        </div>
                    </form>
                    @if($cart->coupon_code)
                        <div class="mt-2 text-success small font-weight-bold">
                            <i class="fa fa-check-circle me-1"></i> Coupon '{{ $cart->coupon_code }}' applied (Saved {{ format_currency($cart->discount_amount) }})
                        </div>
                    @endif
                </div>

                <!-- Price Summary -->
                <div class="card border-0 shadow-sm p-4 bg-white">
                    <h6 class="fw-bold text-dark mb-3">Order Price Details</h6>
                    <div class="d-flex justify-content-between mb-2 text-muted">
                        <span>Bag Subtotal:</span>
                        <span class="fw-semibold text-dark">{{ format_currency($cart->subtotal) }}</span>
                    </div>

                    @if($cart->discount_amount > 0)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Coupon Discount:</span>
                            <span class="fw-semibold">-{{ format_currency($cart->discount_amount) }}</span>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between mb-2 text-muted">
                        <span>Delivery / Shipping:</span>
                        @if($cart->subtotal > 500)
                            <span class="fw-bold text-success">FREE</span>
                        @else
                            <span class="fw-semibold text-dark">{{ format_currency(15) }}</span>
                        @endif
                    </div>

                    <hr class="my-3">

                    <div class="d-flex justify-content-between fs-5 font-weight-bold text-dark mb-4">
                        <span>Total Amount:</span>
                        <span class="text-primary">{{ format_currency($cart->total + ($cart->subtotal > 500 ? 0 : 15)) }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg w-100 font-weight-bold py-3">
                        PROCEED TO CHECKOUT <i class="fa fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5 bg-white rounded shadow-sm">
            <i class="fa-solid fa-bag-shopping fs-1 text-muted mb-3 d-block"></i>
            <h4>Your Shopping Bag is empty!</h4>
            <p class="text-muted small">Explore our latest fashion collections and add your favorite items.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary px-4 py-2 mt-2 font-weight-bold">Start Shopping Now</a>
        </div>
    @endif
</div>
@endsection

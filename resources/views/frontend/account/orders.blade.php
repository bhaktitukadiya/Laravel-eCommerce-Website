@extends('frontend.layouts.master')

@section('title', 'My Orders - ' . \App\Models\SiteSetting::get('site_name', 'ecommerce'))

@section('content')
<div class="container py-5">
    @include('frontend.layouts.breadcrumbs', [
        'items' => [
            'My Account' => route('customer.dashboard'),
            'Order History' => null,
        ]
    ])
    <div class="row g-4">
        <!-- Customer Account Sidebar -->
        <div class="col-md-3">
            @include('frontend.account.partials.sidebar')
        </div>

        <!-- Orders Main Section -->
        <div class="col-md-9">
            <div class="card th-account-card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-box me-2 text-dark"></i> My Orders History</h5>
                        <small class="text-muted">Track and review past purchases and rate delivered products.</small>
                    </div>
                    <span class="badge bg-dark text-white px-3 py-2">{{ $orders->total() }} Total Orders</span>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-dark alert-dismissible fade show mb-4 rounded-2" role="alert">
                            <i class="fa-solid fa-circle-check me-2 text-success"></i> {{ session('success') }}
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mb-4 rounded-2" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($orders->isEmpty())
                        <div class="text-center py-5">
                            <div class="bg-light rounded-circle p-4 d-inline-block mb-3 border">
                                <i class="fa-solid fa-box-open fs-1 text-muted"></i>
                            </div>
                            <h5 class="th-serif fw-bold text-dark">No orders found</h5>
                            <p class="text-muted small">You haven't placed any orders yet. Start exploring our collections today!</p>
                            <a href="{{ route('shop.index') }}" class="btn btn-dark px-4 py-2 mt-2">
                                <i class="fa-solid fa-bag-shopping me-2"></i> Start Shopping
                            </a>
                        </div>
                    @else
                        <div class="d-flex flex-column gap-4">
                            @foreach($orders as $order)
                                <div class="card border rounded-3 overflow-hidden shadow-xs">
                                    <!-- Order Header -->
                                    <div class="card-header bg-light d-flex flex-wrap justify-content-between align-items-center py-3 px-4 border-bottom">
                                        <div class="d-flex gap-4 align-items-center flex-wrap">
                                            <div>
                                                <small class="text-muted text-uppercase d-block fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Order Reference</small>
                                                <span class="fw-bold text-dark">{{ $order->order_number }}</span>
                                            </div>
                                            <div>
                                                <small class="text-muted text-uppercase d-block fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Date Placed</small>
                                                <span class="text-secondary small">{{ $order->created_at->format('M d, Y') }}</span>
                                            </div>
                                            <div>
                                                <small class="text-muted text-uppercase d-block fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Amount</small>
                                                <span class="fw-bold text-dark">{{ format_currency($order->grand_total) }}</span>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2 align-items-center mt-2 mt-sm-0 flex-wrap">
                                            <!-- Pay Now Button for Unpaid Orders -->
                                            @if($order->payment_status !== 'paid' && $order->order_status !== 'cancelled')
                                                @if($order->payment_method === 'upi_qr')
                                                    <a href="{{ route('payment.upi.show', $order->id) }}" class="btn btn-success btn-sm py-1 px-2 rounded-2 fw-semibold text-white">
                                                        <i class="fa-solid fa-qrcode me-1"></i> Pay via UPI
                                                    </a>
                                                @elseif($order->payment_method === 'razorpay')
                                                    <a href="{{ route('payment.razorpay.show', $order->id) }}" class="btn btn-dark btn-sm py-1 px-2 rounded-2 fw-semibold">
                                                        <i class="fa-solid fa-bolt text-warning me-1"></i> Pay with Razorpay / UPI
                                                    </a>
                                                @endif
                                            @endif
                                            <!-- GST Tax Invoice Button -->
                                            <a href="{{ route('customer.orders.invoice', $order->id) }}" target="_blank" class="btn btn-outline-dark btn-sm py-1 px-2 rounded-2 fw-semibold" title="View & Download GST Tax Invoice">
                                                <i class="fa-solid fa-file-invoice text-primary me-1"></i> Tax Invoice
                                            </a>
                                            <!-- Payment Status Badge -->
                                            <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success-subtle text-success border border-success' : 'bg-warning-subtle text-warning border border-warning' }} px-2 py-2">
                                                <i class="fa-solid fa-credit-card me-1"></i> {{ ucfirst($order->payment_status) }}
                                            </span>
                                            <!-- Order Status Badge -->
                                            <span class="badge {{ $order->order_status === 'delivered' ? 'bg-success' : ($order->order_status === 'cancelled' ? 'bg-danger' : 'bg-dark') }} px-2 py-2 text-uppercase">
                                                <i class="fa-solid {{ $order->order_status === 'delivered' ? 'fa-circle-check' : 'fa-truck' }} me-1"></i> {{ ucfirst($order->order_status) }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Order Items -->
                                    <div class="card-body p-4">
                                        <div class="d-flex flex-column gap-3">
                                            @foreach($order->items as $item)
                                                @php
                                                    $existingReview = isset($userReviews) && $item->product_id ? $userReviews->get($item->product_id) : null;
                                                    $productImg = '';
                                                    if ($item->product && $item->product->primary_image) {
                                                        $productImg = \Illuminate\Support\Str::startsWith($item->product->primary_image, ['http://', 'https://']) ? $item->product->primary_image : asset('storage/' . $item->product->primary_image);
                                                    } elseif ($item->product && $item->product->image) {
                                                        $productImg = \Illuminate\Support\Str::startsWith($item->product->image, ['http://', 'https://']) ? $item->product->image : asset('storage/' . $item->product->image);
                                                    }
                                                @endphp
                                                <div class="border rounded-2 p-3 bg-white">
                                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pb-2">
                                                        <div class="d-flex align-items-center gap-3">
                                                            @if($productImg)
                                                                <img src="{{ $productImg }}" class="rounded border" style="width: 60px; height: 60px; object-fit: cover;">
                                                            @else
                                                                <div class="bg-light rounded border d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                                    <i class="fa-solid fa-box text-muted"></i>
                                                                </div>
                                                            @endif
                                                            <div>
                                                                <h6 class="fw-bold text-dark mb-1">
                                                                    @if($item->product)
                                                                        <a href="{{ route('shop.show', $item->product->slug) }}" class="text-dark text-decoration-none hover-underline">
                                                                            {{ $item->product_name }}
                                                                        </a>
                                                                    @else
                                                                        {{ $item->product_name }}
                                                                    @endif
                                                                </h6>
                                                                <small class="text-muted">Qty: {{ $item->quantity }} &times; {{ format_currency($item->price) }}</small>
                                                            </div>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="fw-bold text-dark">{{ format_currency($item->total ?? ($item->price * $item->quantity)) }}</span>
                                                        </div>
                                                    </div>

                                                    <!-- Delivered Product Individual Rating & Comment Action -->
                                                    @if($item->product_id)
                                                        <div class="mt-2 pt-2 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                            @if(in_array(strtolower(trim($order->order_status)), ['delivered', 'completed']))
                                                                @if($existingReview)
                                                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                                                        <span class="text-warning small">
                                                                            @for($i = 1; $i <= 5; $i++)
                                                                                <i class="{{ $i <= $existingReview->rating ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                                                                            @endfor
                                                                        </span>
                                                                        <span class="small fw-bold text-dark">{{ $existingReview->rating }}/5 Stars</span>
                                                                        @if($existingReview->review)
                                                                            <span class="small text-muted fst-italic">"{{ \Illuminate\Support\Str::limit($existingReview->review, 50) }}"</span>
                                                                        @endif
                                                                    </div>
                                                                    <button type="button" class="btn btn-outline-dark btn-sm py-1 px-3 rounded-2 fw-semibold"
                                                                        onclick="openProductReviewModal({{ $item->product_id }}, '{{ addslashes($item->product_name) }}', '{{ $productImg }}', {{ $existingReview->rating }}, '{{ addslashes($existingReview->review ?? '') }}')">
                                                                        <i class="fa-solid fa-pencil me-1"></i> Edit Review
                                                                    </button>
                                                                @else
                                                                    <div class="small text-muted">
                                                                        <i class="fa-solid fa-circle-check text-success me-1"></i> Item Delivered. How do you like this product?
                                                                    </div>
                                                                    <button type="button" class="btn btn-dark btn-sm py-1 px-3 rounded-2 fw-semibold"
                                                                        onclick="openProductReviewModal({{ $item->product_id }}, '{{ addslashes($item->product_name) }}', '{{ $productImg }}', 5, '')">
                                                                        <i class="fa-solid fa-star text-warning me-1"></i> Rate &amp; Review
                                                                    </button>
                                                                @endif
                                                            @else
                                                                <small class="text-muted">
                                                                    <i class="fa-solid fa-truck-fast me-1"></i> Product rating & review unlocks once order is delivered.
                                                                </small>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Order Footer Shipping Address Summary -->
                                    <div class="card-footer bg-white border-top p-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <small class="text-muted">
                                            <i class="fa-solid fa-location-dot me-1 text-secondary"></i> Destination: <strong>{{ $order->shipping_name }}</strong>, {{ $order->shipping_address }}, {{ $order->shipping_city }}
                                        </small>
                                        @if($order->payment_method === 'upi_qr' && $order->payment_status !== 'paid')
                                            <a href="{{ route('payment.upi.show', $order->id) }}" class="btn btn-sm btn-dark">
                                                Complete UPI Payment
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($orders->hasPages())
                            <div class="mt-4">
                                {{ $orders->links() }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Product Rating & Review Modal -->
<div class="modal fade" id="productReviewModal" tabindex="-1" aria-labelledby="productReviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-3 border-0 shadow">
            <div class="modal-header bg-dark text-white py-3">
                <h6 class="modal-title fw-bold" id="productReviewModalLabel">
                    <i class="fa-solid fa-star text-warning me-2"></i> Rate & Review Delivered Product
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="productReviewForm" method="POST" action="">
                @csrf
                <div class="modal-body p-4">
                    <!-- Product Info Header -->
                    <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-2 mb-4 border">
                        <img id="modalProductImg" src="" class="rounded border" style="width: 55px; height: 55px; object-fit: cover; display: none;">
                        <div id="modalProductImgPlaceholder" class="bg-secondary-subtle rounded border d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                            <i class="fa-solid fa-box text-muted"></i>
                        </div>
                        <div>
                            <div class="text-muted small text-uppercase fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Product Item</div>
                            <h6 class="fw-bold text-dark mb-0" id="modalProductName">Product Name</h6>
                        </div>
                    </div>

                    <!-- 5-Star Rating Selector -->
                    <div class="mb-4 text-center">
                        <label class="form-label small fw-bold text-uppercase d-block mb-2" style="letter-spacing: 0.05em;">
                            Your Star Rating <span class="text-danger">*</span>
                        </label>
                        <input type="hidden" name="rating" id="reviewRatingInput" value="5">
                        <div class="d-flex justify-content-center gap-2 star-rating-widget" style="font-size: 2rem; cursor: pointer;">
                            <i class="fa-solid fa-star text-warning star-select-icon" data-star="1"></i>
                            <i class="fa-solid fa-star text-warning star-select-icon" data-star="2"></i>
                            <i class="fa-solid fa-star text-warning star-select-icon" data-star="3"></i>
                            <i class="fa-solid fa-star text-warning star-select-icon" data-star="4"></i>
                            <i class="fa-solid fa-star text-warning star-select-icon" data-star="5"></i>
                        </div>
                        <div class="small fw-semibold text-dark mt-1" id="starRatingLabel">5 - Excellent</div>
                    </div>

                    <!-- Review Comment / Feedback -->
                    <div class="mb-3">
                        <label for="reviewTextInput" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">
                            Your Review / Comments
                        </label>
                        <textarea name="review" id="reviewTextInput" rows="4" class="form-control rounded-2" placeholder="How was the product quality, fit, finish, or delivery? Write your feedback here..."></textarea>
                        <small class="text-muted">Your verified review will be displayed on the product page.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 px-4 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark btn-sm px-4 fw-semibold">
                        <i class="fa-solid fa-paper-plane me-1"></i> Submit Review
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const ratingLabels = {
    1: '1 - Poor',
    2: '2 - Fair',
    3: '3 - Good',
    4: '4 - Very Good',
    5: '5 - Excellent'
};

document.addEventListener('DOMContentLoaded', function() {
    const starIcons = document.querySelectorAll('.star-select-icon');
    const ratingInput = document.getElementById('reviewRatingInput');
    const ratingLabel = document.getElementById('starRatingLabel');

    starIcons.forEach(icon => {
        icon.addEventListener('mouseenter', function() {
            const val = parseInt(this.getAttribute('data-star'));
            updateStarDisplay(val);
        });

        icon.addEventListener('click', function() {
            const val = parseInt(this.getAttribute('data-star'));
            ratingInput.value = val;
            updateStarDisplay(val);
            if (ratingLabel) ratingLabel.textContent = ratingLabels[val] || (val + ' Stars');
        });
    });

    const widget = document.querySelector('.star-rating-widget');
    if (widget) {
        widget.addEventListener('mouseleave', function() {
            const currentVal = parseInt(ratingInput.value) || 5;
            updateStarDisplay(currentVal);
            if (ratingLabel) ratingLabel.textContent = ratingLabels[currentVal] || (currentVal + ' Stars');
        });
    }
});

function updateStarDisplay(rating) {
    document.querySelectorAll('.star-select-icon').forEach(icon => {
        const starVal = parseInt(icon.getAttribute('data-star'));
        if (starVal <= rating) {
            icon.classList.remove('fa-regular', 'text-muted');
            icon.classList.add('fa-solid', 'text-warning');
        } else {
            icon.classList.remove('fa-solid', 'text-warning');
            icon.classList.add('fa-regular', 'text-muted');
        }
    });
}

function openProductReviewModal(productId, productName, productImg, existingRating, existingReview) {
    const form = document.getElementById('productReviewForm');
    form.action = "{{ url('products') }}/" + productId + "/reviews";

    document.getElementById('modalProductName').textContent = productName;

    const imgEl = document.getElementById('modalProductImg');
    const placeholderEl = document.getElementById('modalProductImgPlaceholder');
    if (productImg && productImg.trim() !== '') {
        imgEl.src = productImg;
        imgEl.style.display = 'block';
        if (placeholderEl) placeholderEl.style.display = 'none';
    } else {
        imgEl.style.display = 'none';
        if (placeholderEl) placeholderEl.style.display = 'flex';
    }

    const rating = existingRating ? parseInt(existingRating) : 5;
    document.getElementById('reviewRatingInput').value = rating;
    updateStarDisplay(rating);
    document.getElementById('starRatingLabel').textContent = ratingLabels[rating] || (rating + ' Stars');

    document.getElementById('reviewTextInput').value = existingReview || '';

    const modal = new bootstrap.Modal(document.getElementById('productReviewModal'));
    modal.show();
}
</script>
@endsection

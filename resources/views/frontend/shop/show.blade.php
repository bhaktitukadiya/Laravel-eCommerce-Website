@extends('frontend.layouts.master')

@section('title', $product->name . ' - ' . \App\Models\SiteSetting::get('site_name', 'The Hanger'))

@section('content')
<div class="container py-4">
    <!-- Breadcrumbs -->
    @include('frontend.layouts.breadcrumbs', [
        'items' => [
            'Shop' => route('shop.index'),
            $product->category->name ?? 'Collection' => $product->category ? route('shop.index', ['category' => $product->category->id]) : null,
            $product->name => null,
        ]
    ])

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-dark alert-dismissible fade show rounded-0 mb-4" role="alert">
            <i class="fa-solid fa-circle-check me-2 text-success"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-0 mb-4" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Product Showcase (Image Gallery + Details) -->
    <div class="row g-5 mb-5 pb-4 border-bottom">
        <!-- 1. Product Image & Gallery Column -->
        <div class="col-lg-6">
            <div class="sticky-top" style="top: 100px;">
                <!-- Main Image Preview -->
                <div class="position-relative mb-3 bg-light border overflow-hidden text-center" style="min-height: 480px; display: flex; align-items: center; justify-content: center;">
                    @php
                        $mainSrc = $product->image ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . $product->image)) : asset('admin/img/placeholder.png');
                    @endphp
                    <img id="mainProductImage" src="{{ $mainSrc }}" class="img-fluid w-100" style="max-height: 580px; object-fit: cover;" alt="{{ $product->name }}">

                    @if($product->discount_percentage > 0)
                        <span class="position-absolute top-0 start-0 bg-black text-white px-3 py-2 small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.75rem;">
                            -{{ $product->discount_percentage }}% OFF
                        </span>
                    @endif
                </div>

                <!-- Gallery Thumbnails Strip -->
                @if($product->images && $product->images->count() > 0)
                    <div class="d-flex gap-2 overflow-x-auto pb-2">
                        <img src="{{ $mainSrc }}" class="border p-1 thumbnail-item active cursor-pointer" style="width: 70px; height: 85px; object-fit: cover; border-color: var(--th-black) !important;" onclick="switchMainImage(this)">
                        @foreach($product->images as $gImg)
                            <img src="{{ asset('storage/' . $gImg->image_path) }}" class="border p-1 thumbnail-item cursor-pointer" style="width: 70px; height: 85px; object-fit: cover;" onclick="switchMainImage(this)">
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- 2. Product Details & Purchase Form Column -->
        <div class="col-lg-6">
            <div class="ps-lg-3">
                <small class="th-card-brand mb-2">{{ $product->brand->name ?? 'Curated Collection' }}</small>
                <h1 class="th-serif display-6 fw-bold text-dark mb-2">{{ $product->name }}</h1>

                <!-- Ratings Summary & Review Jump Link -->
                @php
                    $approvedReviews = $product->reviews->where('status', 'approved');
                    $avgRating = $approvedReviews->avg('rating') ?: 5.0;
                    $reviewCount = $approvedReviews->count();
                @endphp
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="text-warning" style="font-size: 0.85rem;">
                        @for($s = 1; $s <= 5; $s++)
                            <i class="fa {{ $s <= round($avgRating) ? 'fa-solid fa-star' : 'fa-regular fa-star text-muted text-opacity-25' }}"></i>
                        @endfor
                    </div>
                    <span class="small fw-bold text-dark">{{ number_format($avgRating, 1) }}</span>
                    <a href="#reviewsSection" onclick="openReviewsTab(event)" class="text-muted small text-decoration-underline ms-1">
                        ({{ $reviewCount }} customer {{ \Illuminate\Support\Str::plural('review', $reviewCount) }})
                    </a>
                </div>

                <!-- Price Breakdown -->
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <h2 class="fw-bold text-dark th-serif mb-0">{{ format_currency($product->discounted_price) }}</h2>
                    @if($product->discounted_price < $product->price)
                        <span class="text-muted text-decoration-line-through fs-5">{{ format_currency($product->price) }}</span>
                        <span class="badge bg-black text-white rounded-0 px-2 py-1 small">SAVE {{ format_currency($product->price - $product->discounted_price) }}</span>
                    @endif
                </div>

                <!-- Stock Status & Short Description -->
                <div class="mb-3">
                    @if($product->quantity > 0)
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-0 px-2 py-1 small fw-semibold">
                            <i class="fa fa-circle-check me-1"></i> In Stock ({{ $product->quantity }} available)
                        </span>
                    @else
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-0 px-2 py-1 small fw-semibold">
                            <i class="fa fa-circle-xmark me-1"></i> Out of Stock
                        </span>
                    @endif
                </div>

                <!-- Add to Bag Form -->
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-4">
                    @csrf
                    <div class="row g-3 align-items-center mb-3">
                        <div class="col-4 col-sm-3">
                            <div class="input-group border">
                                <button type="button" class="btn btn-light rounded-0 px-2" onclick="adjustQty(-1)">-</button>
                                <input type="number" name="quantity" id="productQty" class="form-control text-center border-0 p-1 bg-transparent" value="1" min="1" max="{{ $product->quantity }}" readonly>
                                <button type="button" class="btn btn-light rounded-0 px-2" onclick="adjustQty(1)">+</button>
                            </div>
                        </div>
                        <div class="col-8 col-sm-9">
                            <button type="submit" class="btn-th-solid w-100 py-2 d-flex align-items-center justify-content-center gap-2" {{ $product->quantity <= 0 ? 'disabled' : '' }}>
                                <i class="fa fa-bag-shopping"></i>
                                <span>{{ $product->quantity > 0 ? 'Add to Bag' : 'Sold Out' }}</span>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Wishlist Toggle & SKU -->
                <div class="d-flex justify-content-between align-items-center py-3 border-top border-bottom mb-4">
                    <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="th-wishlist-form" data-product-id="{{ $product->id }}">
                        @csrf
                        @php $isWish = $product->is_wishlisted; @endphp
                        <button type="submit" class="btn btn-link text-decoration-none p-0 small fw-bold text-uppercase {{ $isWish ? 'text-danger' : 'text-dark' }}" style="letter-spacing: 0.08em;">
                            <i class="{{ $isWish ? 'fa-solid fa-heart text-danger' : 'fa-regular fa-heart' }} me-1"></i>
                            <span class="wishlist-btn-text">{{ $isWish ? 'In Wishlist (Saved)' : 'Save to Wishlist' }}</span>
                        </button>
                    </form>

                    <div class="text-muted small font-monospace">SKU: {{ $product->sku ?? 'TH-' . $product->id }}</div>
                </div>

                <!-- Store Guarantees Box -->
                <div class="bg-light p-3 border">
                    <div class="row g-2 text-muted small">
                        <div class="col-6"><i class="fa fa-truck text-dark me-2"></i> Free Express Shipping &gt; $500</div>
                        <div class="col-6"><i class="fa fa-shield-halved text-dark me-2"></i> 100% Authentic Guarantee</div>
                        <div class="col-6"><i class="fa fa-rotate-left text-dark me-2"></i> 14 Days Easy Returns</div>
                        <div class="col-6"><i class="fa fa-lock text-dark me-2"></i> 256-Bit Encrypted Payments</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Information Tabs & Verified Reviews -->
    <style>
        .th-product-tabs {
            border-bottom: 2px solid #e5e7eb;
            display: flex;
            gap: 0.5rem;
            list-style: none;
            padding-left: 0;
            margin-bottom: 1.5rem;
        }
        .th-product-tabs .nav-item {
            margin-bottom: 0;
        }
        .th-product-tabs .nav-link {
            border: none !important;
            border-bottom: 2px solid transparent !important;
            margin-bottom: -2px;
            color: #6b7280 !important;
            font-weight: 600;
            font-size: 0.82rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.85rem 1.5rem;
            background: transparent !important;
            border-radius: 0 !important;
            transition: all 0.2s ease-in-out;
        }
        .th-product-tabs .nav-link:hover {
            color: #111827 !important;
            border-bottom-color: #9ca3af !important;
        }
        .th-product-tabs .nav-link.active {
            color: #111827 !important;
            border-bottom: 2px solid #111827 !important;
            font-weight: 700 !important;
        }
    </style>

    <div id="reviewsSection" class="mb-5">
        <ul class="nav th-product-tabs" id="productTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc-pane" type="button" role="tab">Description</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="spec-tab" data-bs-toggle="tab" data-bs-target="#spec-pane" type="button" role="tab">Specifications</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews-pane" type="button" role="tab">Customer Reviews ({{ $reviewCount }})</button>
            </li>
        </ul>

        <div class="tab-content" id="productTabContent">
            <!-- Tab 1: Description -->
            <div class="tab-pane fade show active p-3" id="desc-pane" role="tabpanel">
                <h5 class="th-serif mb-3">Product Overview & Details</h5>
                <p class="text-secondary" style="line-height: 1.8;">
                    {{ $product->description ?: 'This piece embodies refined simplicity, crafted using premium fabrics selected for both texture and longevity. Designed to transition seamlessly from day to evening wear with understated modern luxury.' }}
                </p>
            </div>

            <!-- Tab 2: Specifications -->
            <div class="tab-pane fade p-3" id="spec-pane" role="tabpanel">
                <table class="table table-bordered mb-0" style="max-width: 600px;">
                    <tbody>
                        <tr>
                            <th class="bg-light w-25 small text-uppercase">Brand</th>
                            <td class="small">{{ $product->brand->name ?? 'The Hanger Edition' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light small text-uppercase">Category</th>
                            <td class="small">{{ $product->category->name ?? 'Apparel' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light small text-uppercase">SKU</th>
                            <td class="small font-monospace">{{ $product->sku ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light small text-uppercase">Care Instructions</th>
                            <td class="small">Machine wash cold inside-out, hang dry or dry clean.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Tab 3: Reviews (Verified Customer Reviews Only) -->
            <div class="tab-pane fade p-3" id="reviews-pane" role="tabpanel">
                <!-- Overall Review Rating Summary Banner -->
                <div class="row g-4 mb-4 pb-4 border-bottom align-items-center">
                    <div class="col-md-4 text-center text-md-start">
                        <div class="display-5 fw-bold th-serif text-dark mb-1">{{ number_format($avgRating, 1) }}</div>
                        <div class="text-warning mb-1" style="font-size: 1.15rem;">
                            @for($s = 1; $s <= 5; $s++)
                                <i class="fa {{ $s <= round($avgRating) ? 'fa-solid fa-star' : 'fa-regular fa-star text-muted text-opacity-25' }}"></i>
                            @endfor
                        </div>
                        <div class="small text-muted">Based on {{ $reviewCount }} verified {{ \Illuminate\Support\Str::plural('review', $reviewCount) }}</div>
                    </div>
                    <div class="col-md-8">
                        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-2 border">
                            <i class="fa-solid fa-shield-check text-success fs-3"></i>
                            <div>
                                <div class="fw-bold text-dark small">Verified Delivered Purchases Only</div>
                                <div class="text-muted small">Reviews and ratings are exclusively submitted by verified customers once their order is delivered.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Verified Customer Reviews List -->
                <div class="d-flex flex-column gap-3">
                    @forelse($approvedReviews as $rev)
                        <div class="p-3 border rounded-2 bg-white">
                            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-bold small" style="width: 32px; height: 32px;">
                                        {{ strtoupper(substr($rev->user->name ?? 'C', 0, 1)) }}
                                    </div>
                                    <span class="fw-bold text-dark">{{ $rev->user->name ?? 'Verified Customer' }}</span>
                                    <span class="badge bg-success-subtle text-success border border-success px-2 py-1" style="font-size: 0.7rem;">
                                        <i class="fa-solid fa-circle-check me-1"></i> Verified Buyer
                                    </span>
                                </div>
                                <small class="text-muted">{{ $rev->created_at->format('M d, Y') }}</small>
                            </div>
                            <div class="text-warning small mb-2">
                                @for($s = 1; $s <= 5; $s++)
                                    <i class="fa {{ $s <= $rev->rating ? 'fa-solid fa-star' : 'fa-regular fa-star text-muted text-opacity-25' }}"></i>
                                @endfor
                                <span class="ms-1 fw-bold text-dark small">{{ $rev->rating }}.0</span>
                            </div>
                            @if($rev->review)
                                <p class="text-secondary small mb-0" style="line-height: 1.6;">"{{ $rev->review }}"</p>
                            @else
                                <p class="text-muted small fst-italic mb-0">Customer rated this product {{ $rev->rating }} out of 5 stars.</p>
                            @endif
                        </div>
                    @empty
                        <div class="text-muted py-5 text-center bg-light border rounded-2">
                            <i class="fa-regular fa-comment-dots fs-1 text-muted mb-3 d-block opacity-50"></i>
                            <h6 class="fw-bold text-dark mb-1">No customer reviews yet</h6>
                            <p class="small text-muted mb-0">Customers who purchase and receive this item will share their verified ratings and reviews.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products Showcase -->
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="mt-5 pt-4 border-top">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <span class="text-uppercase small fw-bold text-muted" style="letter-spacing: 0.12em;">Complete The Look</span>
                    <h3 class="th-serif mb-0">You May Also Like</h3>
                </div>
                <a href="{{ route('shop.index', ['category' => $product->category_id]) }}" class="btn-th-outline btn-th-sm text-decoration-none d-none d-md-inline-block">View All in Category</a>
            </div>

            <div class="row row-cols-2 row-cols-md-4 g-4">
                @foreach($relatedProducts as $relProduct)
                    <div class="col">
                        <div class="th-product-card">
                            <div class="th-card-image-wrapper">
                                @if($relProduct->discount_percentage > 0)
                                    <span class="th-badge th-badge-discount">-{{ $relProduct->discount_percentage }}% OFF</span>
                                @endif

                                <a href="{{ route('shop.show', $relProduct->slug ?: $relProduct->id) }}">
                                    <img src="{{ $relProduct->image ? (\Illuminate\Support\Str::startsWith($relProduct->image, ['http://', 'https://']) ? $relProduct->image : asset('storage/' . $relProduct->image)) : asset('admin/img/placeholder.png') }}" class="img-primary" alt="{{ $relProduct->name }}">
                                </a>
                            </div>
                            <div>
                                <small class="th-card-brand">{{ $relProduct->brand->name ?? 'Apparel' }}</small>
                                <h6 class="th-card-title mb-1">
                                    <a href="{{ route('shop.show', $relProduct->slug ?: $relProduct->id) }}" class="text-dark">{{ $relProduct->name }}</a>
                                </h6>
                                <div class="th-card-price">
                                    <span>{{ format_currency($relProduct->discounted_price) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
    function switchMainImage(thumbEl) {
        document.getElementById('mainProductImage').src = thumbEl.src;
        document.querySelectorAll('.thumbnail-item').forEach(el => el.style.borderColor = '#e6e6e6');
        thumbEl.style.borderColor = '#111111';
    }

    function adjustQty(amount) {
        const input = document.getElementById('productQty');
        let val = parseInt(input.value) || 1;
        val += amount;
        if (val < 1) val = 1;
        input.value = val;
    }

    function openReviewsTab(event) {
        if (event) event.preventDefault();
        const reviewTabBtn = document.getElementById('reviews-tab');
        if (reviewTabBtn) {
            const tab = bootstrap.Tab.getOrCreateInstance(reviewTabBtn);
            tab.show();
        }
        const section = document.getElementById('reviewsSection');
        if (section) {
            section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (window.location.hash === '#reviewsSection' || window.location.hash === '#reviews') {
            openReviewsTab();
        }
    });
</script>
@endsection

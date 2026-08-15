@extends('frontend.layouts.master')

@section('title', $product->name . ' - ' . \App\Models\SiteSetting::get('site_name', 'The Hanger'))

@section('content')
<div class="container py-4">
    <!-- Breadcrumbs -->
    <div class="th-breadcrumbs mb-4">
        <a href="{{ route('home') }}">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ route('shop.index') }}">Shop</a>
        @if($product->category)
            <span class="mx-2">/</span>
            <a href="{{ route('shop.index', ['category' => $product->category->id]) }}">{{ $product->category->name }}</a>
        @endif
        <span class="mx-2">/</span>
        <span class="text-dark">{{ $product->name }}</span>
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

    <!-- Product Top Section: Gallery + Purchase Column -->
    <div class="row g-5 mb-5 pb-4 border-bottom">
        <!-- 1. Interactive High-Res Gallery Column -->
        <div class="col-lg-6">
            <div class="position-sticky" style="top: 100px;">
                <!-- Main Product Image Frame -->
                <div class="th-card-image-wrapper mb-3" style="padding-top: 115%;">
                    @if($product->discount_percentage > 0)
                        <span class="th-badge th-badge-discount">-{{ $product->discount_percentage }}% OFF</span>
                    @endif

                    <img id="mainProductImage" src="{{ $product->image ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . $product->image)) : asset('admin/img/placeholder.png') }}" class="img-primary" alt="{{ $product->name }}">
                </div>

                <!-- Gallery Thumbnails Strip -->
                @if($product->images && $product->images->count() > 0)
                    <div class="d-flex gap-2 overflow-x-auto justify-content-start pt-1">
                        @php
                            $mainSrc = $product->image ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . $product->image)) : asset('admin/img/placeholder.png');
                        @endphp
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
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="text-warning" style="font-size: 0.85rem;">
                        @for($s = 1; $s <= 5; $s++)
                            <i class="fa {{ $s <= round($product->reviews->avg('rating') ?: 5) ? 'fa-star' : 'fa-star text-muted text-opacity-25' }}"></i>
                        @endfor
                    </div>
                    <span class="small fw-bold text-dark">{{ number_format($product->reviews->avg('rating') ?: 5.0, 1) }}</span>
                    <a href="#reviewsSection" class="text-muted small text-decoration-underline ms-1">({{ $product->reviews->count() }} customer reviews)</a>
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
                            <i class="fa fa-circle-xmark me-1"></i> Currently Out of Stock
                        </span>
                    @endif
                </div>

                <p class="text-secondary mb-4" style="line-height: 1.8; font-size: 0.95rem;">
                    {{ $product->description ?: 'Designed with functional elegance, refined silhouette, and top-tier materials for lasting wear.' }}
                </p>

                <!-- Purchase Action Form -->
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-4">
                    @csrf
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="d-flex border border-dark align-items-center" style="width: 120px;">
                            <button type="button" class="btn btn-sm btn-link text-dark text-decoration-none px-2" onclick="adjustQty(-1)"><i class="fa fa-minus"></i></button>
                            <input type="number" name="quantity" id="productQty" class="form-control form-control-sm text-center border-0 fw-bold" value="1" min="1" max="{{ $product->quantity ?? 99 }}">
                            <button type="button" class="btn btn-sm btn-link text-dark text-decoration-none px-2" onclick="adjustQty(1)"><i class="fa fa-plus"></i></button>
                        </div>

                        <button type="submit" class="btn-th-solid flex-grow-1 py-3" {{ $product->quantity <= 0 ? 'disabled' : '' }}>
                            <i class="fa fa-cart-plus me-2"></i> Add To Shopping Bag
                        </button>
                    </div>
                </form>

                <!-- Secondary Actions: Wishlist + SKU Meta -->
                <div class="d-flex align-items-center justify-content-between pt-3 border-top mb-4">
                    <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-link text-dark text-decoration-none p-0 small fw-bold text-uppercase" style="letter-spacing: 0.08em;">
                            <i class="fa-regular fa-heart me-1"></i> Save to Wishlist
                        </button>
                    </form>

                    <div class="text-muted small font-monospace">SKU: {{ $product->sku ?? 'TH-' . $product->id }}</div>
                </div>

                <!-- Store Guarantees Box (The Hanger Signature) -->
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
    <div id="reviewsSection" class="mb-5">
        <ul class="nav nav-tabs border-dark mb-4" id="productTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active text-uppercase fw-bold text-dark rounded-0 border-dark border-bottom-0 py-3 px-4" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc-pane" type="button" role="tab" style="letter-spacing: 0.08em; font-size: 0.8rem;">Description</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-uppercase fw-bold text-muted rounded-0 py-3 px-4" id="spec-tab" data-bs-toggle="tab" data-bs-target="#spec-pane" type="button" role="tab" style="letter-spacing: 0.08em; font-size: 0.8rem;">Specifications</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-uppercase fw-bold text-muted rounded-0 py-3 px-4" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews-pane" type="button" role="tab" style="letter-spacing: 0.08em; font-size: 0.8rem;">Customer Reviews ({{ $product->reviews->count() }})</button>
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

            <!-- Tab 3: Reviews -->
            <div class="tab-pane fade p-3" id="reviews-pane" role="tabpanel">
                <div class="row g-5">
                    <!-- Reviews List -->
                    <div class="col-lg-7">
                        <h5 class="th-serif mb-4">Customer Reviews ({{ $product->reviews->count() }})</h5>

                        @forelse($product->reviews->where('status', 'approved') as $rev)
                            <div class="border-bottom pb-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-dark">{{ $rev->user->name ?? 'Verified Customer' }}</span>
                                    <small class="text-muted">{{ $rev->created_at->format('M d, Y') }}</small>
                                </div>
                                <div class="text-warning small mb-2">
                                    @for($s = 1; $s <= 5; $s++)
                                        <i class="fa {{ $s <= $rev->rating ? 'fa-star' : 'fa-star text-muted text-opacity-25' }}"></i>
                                    @endfor
                                </div>
                                <p class="text-secondary small mb-0">"{{ $rev->review }}"</p>
                            </div>
                        @empty
                            <div class="text-muted py-4 text-center">
                                <i class="fa-regular fa-comment-dots fs-2 text-muted mb-2 d-block"></i>
                                No reviews yet. Be the first to review this product!
                            </div>
                        @endforelse
                    </div>

                    <!-- Review Submission Box -->
                    <div class="col-lg-5">
                        <div class="bg-light p-4 border">
                            <h6 class="th-serif mb-3">Write a Customer Review</h6>
                            @auth
                                <form action="{{ route('products.reviews.store', $product->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Overall Rating <span class="text-danger">*</span></label>
                                        <select name="rating" class="form-select form-select-sm rounded-0" required>
                                            <option value="5">5 Stars - Outstanding</option>
                                            <option value="4">4 Stars - Very Good</option>
                                            <option value="3">3 Stars - Average</option>
                                            <option value="2">2 Stars - Below Average</option>
                                            <option value="1">1 Star - Poor</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Your Comments <span class="text-danger">*</span></label>
                                        <textarea name="review" rows="3" class="form-control rounded-0" placeholder="Share your experience..." required></textarea>
                                    </div>
                                    <button type="submit" class="btn-th-solid btn-th-sm w-100">Submit Review</button>
                                </form>
                            @else
                                <p class="small text-muted mb-3">Please sign in to your account to leave a verified product review.</p>
                                <a href="{{ route('login') }}" class="btn-th-solid btn-th-sm w-100 text-center">Sign In &rarr;</a>
                            @endauth
                        </div>
                    </div>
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

                                <a href="{{ route('shop.show', $relProduct->id) }}">
                                    <img src="{{ $relProduct->image ? (\Illuminate\Support\Str::startsWith($relProduct->image, ['http://', 'https://']) ? $relProduct->image : asset('storage/' . $relProduct->image)) : asset('admin/img/placeholder.png') }}" class="img-primary" alt="{{ $relProduct->name }}">
                                </a>
                            </div>
                            <div>
                                <small class="th-card-brand">{{ $relProduct->brand->name ?? 'Apparel' }}</small>
                                <h6 class="th-card-title mb-1">
                                    <a href="{{ route('shop.show', $relProduct->id) }}" class="text-dark">{{ $relProduct->name }}</a>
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
</script>
@endsection

@extends('frontend.layouts.master')

@section('title', $product->name)

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop.index') }}" class="text-decoration-none">Shop</a></li>
            @if($product->category)
                <li class="breadcrumb-item"><a href="{{ route('shop.index', ['category' => $product->category->id]) }}" class="text-decoration-none">{{ $product->category->name }}</a></li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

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

    <div class="row g-4 mb-5">
        <!-- Gallery Images Column -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-3 bg-white">
                <div class="text-center mb-3">
                    <img id="mainProductImage" src="{{ $product->image ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . $product->image)) : asset('admin/img/placeholder.png') }}" class="img-fluid rounded" style="max-height: 450px; object-fit: contain;">
                </div>

                <!-- Gallery Thumbnails Switcher -->
                @if($product->images && $product->images->count() > 0)
                    <div class="d-flex gap-2 overflow-x-auto justify-content-center pt-2 border-top">
                        <img src="{{ \Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . $product->image) }}" class="rounded border p-1 thumbnail-btn active cursor-pointer" style="width: 60px; height: 60px; object-fit: cover;" onclick="switchMainImage(this.src)">
                        @foreach($product->images as $gImg)
                            <img src="{{ asset('storage/' . $gImg->image_path) }}" class="rounded border p-1 thumbnail-btn cursor-pointer" style="width: 60px; height: 60px; object-fit: cover;" onclick="switchMainImage(this.src)">
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Product Details Column -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 bg-white h-100">
                <small class="text-primary text-uppercase fw-bold mb-1 d-block" style="letter-spacing: 1px;">{{ $product->brand->name ?? 'Brand' }}</small>
                <h2 class="fw-extrabold text-dark mb-2">{{ $product->name }}</h2>

                <!-- Rating & Reviews Counter -->
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="text-warning">
                        @for($s = 1; $s <= 5; $s++)
                            <i class="fa {{ $s <= round($product->reviews->avg('rating') ?: 5) ? 'fa-star' : 'fa-star-o text-muted' }}"></i>
                        @endfor
                    </div>
                    <span class="small fw-bold text-dark">{{ number_format($product->reviews->avg('rating') ?: 5.0, 1) }}</span>
                    <span class="text-muted small">({{ $product->reviews->count() }} customer reviews)</span>
                </div>

                <!-- Price Breakdown -->
                <div class="p-3 bg-light rounded mb-4 d-flex align-items-center gap-3">
                    <h3 class="fw-bold text-dark mb-0">{{ format_currency($product->discounted_price) }}</h3>
                    @if($product->discounted_price < $product->price)
                        <span class="text-muted text-decoration-line-through fs-5">{{ format_currency($product->price) }}</span>
                        <span class="badge bg-danger fs-6">{{ $product->discount_percentage }}% OFF</span>
                    @endif
                </div>

                <p class="text-muted mb-4">{{ $product->description ?: 'No detailed product description available.' }}</p>

                <!-- Stock Badge -->
                <div class="mb-4">
                    @if($product->quantity > 0)
                        <span class="badge bg-success-subtle text-success fs-6 p-2"><i class="fa fa-circle-check me-1"></i> In Stock ({{ $product->quantity }} available)</span>
                    @else
                        <span class="badge bg-danger-subtle text-danger fs-6 p-2"><i class="fa fa-circle-xmark me-1"></i> Out of Stock</span>
                    @endif
                </div>

                <!-- Add to Cart Form -->
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-4">
                    @csrf
                    <div class="row g-3 align-items-center mb-3">
                        <div class="col-auto">
                            <label for="quantity" class="form-label font-weight-bold mb-0">Qty:</label>
                        </div>
                        <div class="col-3">
                            <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="{{ $product->quantity }}">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg px-4 font-weight-bold flex-grow-1" {{ $product->quantity <= 0 ? 'disabled' : '' }}>
                            <i class="fa fa-cart-plus me-2"></i> ADD TO BAG
                        </button>
                        <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-lg px-3" title="Wishlist">
                                <i class="fa-regular fa-heart"></i>
                            </button>
                        </form>
                    </div>
                </form>

                <div class="border-top pt-3 text-muted small">
                    <div><i class="fa fa-shield-halved text-success me-2"></i> 100% Genuine Guaranteed</div>
                    <div><i class="fa fa-rotate-left text-primary me-2"></i> 14 Days Easy Returns</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Verified Customer Reviews Section -->
    <div class="card border-0 shadow-sm p-4 bg-white mb-5">
        <h4 class="fw-bold text-dark mb-4"><i class="fa fa-star text-warning me-2"></i>Customer Reviews & Ratings</h4>

        @auth
            <!-- Review Submission Form -->
            <div class="card bg-light border p-4 mb-4">
                <h6 class="fw-bold text-dark mb-3">Write a Customer Review</h6>
                <form action="{{ route('products.reviews.store', $product->id) }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="rating" class="form-label font-weight-bold">Rating <span class="text-danger">*</span></label>
                            <select name="rating" id="rating" class="form-select" required>
                                <option value="5">5 Stars ⭐⭐⭐⭐⭐</option>
                                <option value="4">4 Stars ⭐⭐⭐⭐</option>
                                <option value="3">3 Stars ⭐⭐⭐</option>
                                <option value="2">2 Stars ⭐⭐</option>
                                <option value="1">1 Star ⭐</option>
                            </select>
                        </div>
                        <div class="col-md-9">
                            <label for="review" class="form-label font-weight-bold">Your Review Comment <span class="text-danger">*</span></label>
                            <textarea name="review" id="review" rows="2" class="form-control" placeholder="Share your experience with this product..." required></textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-primary btn-sm px-4">Submit Review</button>
                    </div>
                </form>
            </div>
        @else
            <div class="alert alert-info small mb-4">
                <i class="fa fa-info-circle me-1"></i> Please <a href="{{ route('login') }}" class="fw-bold">sign in</a> to leave a product review.
            </div>
        @endauth

        <!-- Reviews List -->
        <div class="d-flex flex-column gap-3">
            @forelse($product->reviews->where('status', 'approved') as $rev)
                <div class="border-bottom pb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div class="fw-bold text-dark">{{ $rev->user->name ?? 'Verified Buyer' }}</div>
                        <small class="text-muted">{{ $rev->created_at->format('M d, Y') }}</small>
                    </div>
                    <div class="text-warning small mb-2">
                        @for($s = 1; $s <= 5; $s++)
                            <i class="fa {{ $s <= $rev->rating ? 'fa-star' : 'fa-star-o text-muted' }}"></i>
                        @endfor
                    </div>
                    <p class="text-dark mb-0 small">"{{ $rev->review }}"</p>
                </div>
            @empty
                <div class="text-muted text-center py-3">No reviews yet for this product. Be the first to write a review!</div>
            @endforelse
        </div>
    </div>
</div>

<script>
function switchMainImage(src) {
    document.getElementById('mainProductImage').src = src;
}
</script>
@endsection

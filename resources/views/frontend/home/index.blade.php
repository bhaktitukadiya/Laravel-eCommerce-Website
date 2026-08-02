@extends('frontend.layouts.master')

@section('title', 'AJIO Inspired Online Fashion & Store')

@section('content')
<!-- Hero Promotional Banner Carousel -->
<div id="heroCarousel" class="carousel slide mb-5 shadow-sm" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
    </div>
    <div class="carousel-inner">
        <!-- Banner 1 -->
        <div class="carousel-item active" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #ffffff; padding: 70px 20px;">
            <div class="container text-center text-md-start">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <span class="badge bg-danger px-3 py-2 fs-6 mb-3 text-uppercase fw-bold"><i class="fa fa-fire me-1"></i> BIG BOLD SALE IS LIVE</span>
                        <h1 class="display-4 fw-extrabold mb-3">UP TO 80% OFF<br><span class="text-warning">INTERNATIONAL BRANDS</span></h1>
                        <p class="lead mb-4 text-slate-300">Shop top-rated footwear, apparel, and accessories with zero payment gateway fees.</p>
                        <a href="{{ route('shop.index') }}" class="btn btn-warning btn-lg px-5 py-3 font-weight-bold shadow text-dark me-2">
                            <i class="fa fa-bag-shopping me-2"></i> SHOP NOW
                        </a>
                        <a href="{{ route('shop.index', ['on_sale' => 1]) }}" class="btn btn-outline-light btn-lg px-4 py-3 font-weight-bold">
                            EXPLORE DEALS
                        </a>
                    </div>
                    <div class="col-md-5 text-center d-none d-md-block">
                        <i class="fa fa-shirt text-warning" style="font-size: 11rem; opacity: 0.85;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Banner 2 -->
        <div class="carousel-item" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); color: #ffffff; padding: 70px 20px;">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <span class="badge bg-warning text-dark px-3 py-2 fs-6 mb-3 text-uppercase fw-bold"><i class="fa fa-qrcode me-1"></i> FREE UPI PAYMENT</span>
                        <h1 class="display-4 fw-extrabold mb-3">ZERO CONVENIENCE FEES<br>INSTANT DISCOUNT</h1>
                        <p class="lead mb-4 text-white-50">Pay via Google Pay, PhonePe, Paytm, or BHIM using our free QR Code Payment Gateway.</p>
                        <a href="{{ route('shop.index') }}" class="btn btn-light btn-lg px-5 py-3 font-weight-bold shadow text-primary">
                            START SHOPPING
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="fa fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Category Filter Chips -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0 text-dark"><i class="fa fa-layer-group me-2 text-primary"></i>Shop By Category</h4>
            <a href="{{ route('shop.index') }}" class="text-primary font-weight-bold text-decoration-none small">View All &rarr;</a>
        </div>
        <div class="row g-3">
            @foreach($categories as $category)
                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                    <a href="{{ route('shop.index', ['category' => $category->id]) }}" class="card text-center p-3 text-decoration-none border-0 shadow-sm h-100 hover-card">
                        <div class="bg-primary-subtle text-primary rounded-circle p-3 mx-auto mb-2 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px;">
                            <i class="fa fa-tags fs-4"></i>
                        </div>
                        <span class="fw-bold text-dark small">{{ $category->name }}</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Featured Products Grid -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1 text-dark"><i class="fa fa-star me-2 text-warning"></i>Trending Products</h4>
                <p class="text-muted small mb-0">Handpicked styles with maximum discounts</p>
            </div>
            <a href="{{ route('shop.index') }}" class="btn btn-outline-primary btn-sm px-3">Explore All Products</a>
        </div>

        <div class="row g-4">
            @forelse($trendingProducts as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card product-card h-100 position-relative">
                        <!-- Discount Badge -->
                        @if($product->discount_percentage > 0)
                            <span class="badge-discount position-absolute top-0 start-0 m-2 z-2">
                                {{ $product->discount_percentage }}% OFF
                            </span>
                        @endif

                        <!-- Wishlist Toggle Button -->
                        <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="position-absolute top-0 end-0 m-2 z-2">
                            @csrf
                            <button type="submit" class="btn btn-light btn-sm rounded-circle shadow-sm border p-0 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" title="Save to Wishlist">
                                <i class="fa-regular fa-heart text-danger"></i>
                            </button>
                        </form>

                        <!-- Product Image -->
                        <a href="{{ route('shop.show', $product->id) }}" class="img-wrapper d-block">
                            @if($product->image)
                                <img src="{{ \Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <div class="d-flex align-items-center justify-content-center h-100 text-muted"><i class="fa fa-image fs-1"></i></div>
                            @endif
                        </a>

                        <div class="card-body p-3 d-flex flex-column">
                            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">{{ $product->brand->name ?? 'Brand' }}</small>
                            <h6 class="fw-bold text-dark text-truncate mb-2" title="{{ $product->name }}">
                                <a href="{{ route('shop.show', $product->id) }}" class="text-dark text-decoration-none">{{ $product->name }}</a>
                            </h6>

                            <!-- Price Breakdown -->
                            <div class="d-flex align-items-center gap-2 mb-3 mt-auto">
                                <span class="fw-bold text-dark fs-5">{{ format_currency($product->discounted_price) }}</span>
                                @if($product->discounted_price < $product->price)
                                    <span class="text-muted text-decoration-line-through small">{{ format_currency($product->price) }}</span>
                                @endif
                            </div>

                            <!-- Add to Cart Button -->
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary btn-sm w-100 font-weight-bold">
                                    <i class="fa fa-cart-plus me-1"></i> ADD TO BAG
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-muted">No trending products available.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@extends('frontend.layouts.master')

@section('title', 'My Saved Wishlist - ' . \App\Models\SiteSetting::get('site_name', 'The Hanger'))

@section('content')
<div class="container py-4">
    <!-- Breadcrumbs -->
    <div class="th-breadcrumbs mb-4">
        <a href="{{ route('home') }}">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ route('shop.index') }}">Shop</a>
        <span class="mx-2">/</span>
        <span class="text-dark">My Wishlist</span>
    </div>

    <div class="d-flex justify-content-between align-items-baseline mb-4 border-bottom pb-3">
        <h1 class="th-serif display-6 fw-bold mb-0">My Wishlist</h1>
        <span class="text-muted small text-uppercase" style="letter-spacing: 0.1em;">{{ $wishlists->count() }} Saved Items</span>
    </div>

    @if(session('success'))
        <div class="alert alert-dark alert-dismissible fade show mb-4 rounded-0" role="alert">
            <i class="fa fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show mb-4 rounded-0" role="alert">
            <i class="fa fa-circle-info me-2"></i> {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($wishlists->count() > 0)
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
            @foreach($wishlists as $wish)
                @if($product = $wish->product)
                    <div class="col">
                        <div class="th-product-card">
                            <div class="th-card-image-wrapper">
                                @if($product->discount_percentage > 0)
                                    <span class="th-badge th-badge-discount">-{{ $product->discount_percentage }}% OFF</span>
                                @endif

                                <!-- Remove from Wishlist Form -->
                                <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="th-wishlist-btn text-danger" title="Remove from wishlist">
                                        <i class="fa-solid fa-heart"></i>
                                    </button>
                                </form>

                                <a href="{{ route('shop.show', $product->id) }}">
                                    @php
                                        $mainImg = $product->image ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . $product->image)) : asset('admin/img/placeholder.png');
                                        $secImg = ($product->images && $product->images->first()) ? asset('storage/' . $product->images->first()->image_path) : $mainImg;
                                    @endphp
                                    <img src="{{ $mainImg }}" class="img-primary" alt="{{ $product->name }}">
                                    <img src="{{ $secImg }}" class="img-hover-reveal" alt="{{ $product->name }}">
                                </a>

                                <div class="th-card-actions">
                                    <button type="button" class="th-action-btn" onclick='openQuickView({
                                        id: {{ $product->id }},
                                        name: @json($product->name),
                                        brand: @json($product->brand->name ?? "Brand"),
                                        priceFormatted: @json(format_currency($product->discounted_price)),
                                        originalPriceFormatted: @json($product->discounted_price < $product->price ? format_currency($product->price) : null),
                                        discountPercentage: {{ $product->discount_percentage ?? 0 }},
                                        image: @json($mainImg),
                                        description: @json($product->description ? \Illuminate\Support\Str::limit($product->description, 140) : "Crafted with premium materials for timeless everyday style.")
                                    })'>
                                        <i class="fa-regular fa-eye"></i> Quick View
                                    </button>

                                    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="m-0 flex-grow-1">
                                        @csrf
                                        <button type="submit" class="th-action-btn w-100" {{ $product->quantity <= 0 ? 'disabled' : '' }}>
                                            <i class="fa-solid fa-cart-plus"></i> Move to Bag
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <div>
                                <small class="th-card-brand">{{ $product->brand->name ?? 'Collection' }}</small>
                                <h6 class="th-card-title mb-1">
                                    <a href="{{ route('shop.show', $product->id) }}" class="text-dark">{{ $product->name }}</a>
                                </h6>
                                <div class="th-card-price">
                                    <span>{{ format_currency($product->discounted_price) }}</span>
                                    @if($product->discounted_price < $product->price)
                                        <span class="original-price">{{ format_currency($product->price) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <div class="text-center py-5 border">
            <i class="fa-regular fa-heart fs-1 text-muted mb-3 d-block"></i>
            <h3 class="th-serif">Your wishlist is empty</h3>
            <p class="text-muted small">Save items you love by clicking the heart icon while browsing our store.</p>
            <a href="{{ route('shop.index') }}" class="btn-th-solid mt-3" style="width: auto;">Start Browsing</a>
        </div>
    @endif
</div>
@endsection

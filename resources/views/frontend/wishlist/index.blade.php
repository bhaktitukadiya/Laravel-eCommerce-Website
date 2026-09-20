@extends('frontend.layouts.master')

@section('title', 'My Saved Wishlist - ' . \App\Models\SiteSetting::get('site_name', 'ecommerce'))

@section('content')
<div class="container py-5">
    @include('frontend.layouts.breadcrumbs', [
        'items' => [
            'My Account' => route('customer.dashboard'),
            'My Wishlist' => null,
        ]
    ])

    <div class="row g-4">
        @auth
            <!-- Customer Account Sidebar -->
            <div class="col-md-3">
                @include('frontend.account.partials.sidebar')
            </div>
            <div class="col-md-9">
        @else
            <div class="col-12">
        @endauth

            <div class="card th-account-card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="fa fa-heart me-2 text-danger"></i>My Wishlist
                        </h5>
                        <small class="text-muted">Saved products you love and want to purchase later.</small>
                    </div>
                    <span class="badge bg-dark text-white px-3 py-2">
                        {{ $wishlists->count() }} Saved {{ \Illuminate\Support\Str::plural('Item', $wishlists->count()) }}
                    </span>
                </div>

                <div class="card-body p-4">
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
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
                            @foreach($wishlists as $wish)
                                @if($product = $wish->product)
                                    <div class="col">
                                        <div class="th-product-card h-100 border p-2 rounded-2 bg-white d-flex flex-column justify-content-between">
                                            <div>
                                                <div class="th-card-image-wrapper position-relative overflow-hidden rounded-2 mb-2">
                                                    @if($product->discount_percentage > 0)
                                                        <span class="th-badge th-badge-discount" style="font-size: 0.65rem; padding: 2px 6px;">-{{ $product->discount_percentage }}%</span>
                                                    @endif

                                                    <!-- Remove from Wishlist Form -->
                                                    <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="position-absolute top-0 end-0 m-1" style="z-index: 5;">
                                                        @csrf
                                                        <button type="submit" class="th-wishlist-btn active wishlisted" title="Remove from wishlist" style="width: 30px; height: 30px; font-size: 0.8rem;">
                                                            <i class="fa-solid fa-heart text-danger"></i>
                                                        </button>
                                                    </form>

                                                    <a href="{{ route('shop.show', $product->id) }}">
                                                        @php
                                                            $mainImg = $product->image ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . $product->image)) : asset('admin/img/placeholder.png');
                                                            $secImg = ($product->images && $product->images->first()) ? asset('storage/' . $product->images->first()->image_path) : $mainImg;
                                                        @endphp
                                                        <img src="{{ $mainImg }}" class="img-primary w-100" alt="{{ $product->name }}" style="height: 190px; object-fit: cover;">
                                                        <img src="{{ $secImg }}" class="img-hover-reveal w-100" alt="{{ $product->name }}" style="height: 190px; object-fit: cover;">
                                                    </a>

                                                    <div class="th-card-actions">
                                                        <button type="button" class="th-action-btn py-1 px-2" style="font-size: 0.75rem;" onclick='openQuickView({
                                                            id: {{ $product->id }},
                                                            name: @json($product->name),
                                                            brand: @json($product->brand->name ?? "Brand"),
                                                            priceFormatted: @json(format_currency($product->discounted_price)),
                                                            originalPriceFormatted: @json($product->discounted_price < $product->price ? format_currency($product->price) : null),
                                                            discountPercentage: {{ $product->discount_percentage ?? 0 }},
                                                            image: @json($mainImg),
                                                            description: @json($product->description ? \Illuminate\Support\Str::limit($product->description, 140) : "Crafted with premium materials for timeless everyday style.")
                                                        })'>
                                                            <i class="fa-regular fa-eye"></i>
                                                        </button>

                                                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="m-0 flex-grow-1">
                                                            @csrf
                                                            <button type="submit" class="th-action-btn w-100 py-1 px-2" style="font-size: 0.75rem;" {{ $product->quantity <= 0 ? 'disabled' : '' }}>
                                                                <i class="fa-solid fa-cart-plus me-1"></i> Add
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>

                                                <small class="th-card-brand text-muted text-uppercase d-block" style="font-size: 0.7rem; letter-spacing: 0.05em;">{{ $product->brand->name ?? 'Collection' }}</small>
                                                <h6 class="th-card-title mb-1" style="font-size: 0.85rem; line-height: 1.3;">
                                                    <a href="{{ route('shop.show', $product->id) }}" class="text-dark fw-bold text-decoration-none text-truncate d-block">{{ $product->name }}</a>
                                                </h6>
                                            </div>

                                            <div class="th-card-price mt-2 pt-1 border-top" style="font-size: 0.85rem;">
                                                <span class="fw-bold text-dark">{{ format_currency($product->discounted_price) }}</span>
                                                @if($product->discounted_price < $product->price)
                                                    <span class="original-price text-muted text-decoration-line-through ms-1 small" style="font-size: 0.75rem;">{{ format_currency($product->price) }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fa-regular fa-heart fs-1 d-block mb-3 text-secondary"></i>
                            <h6 class="fw-bold text-dark">Your wishlist is currently empty</h6>
                            <p class="small text-muted mb-3">Browse our store and click the heart icon on items you love to save them here.</p>
                            <a href="{{ route('shop.index') }}" class="btn btn-dark btn-sm px-4">
                                <i class="fa fa-bag-shopping me-1"></i> Explore Shop
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

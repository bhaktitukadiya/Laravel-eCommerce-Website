@extends('frontend.layouts.master')

@section('title', 'My Saved Wishlist')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold text-dark mb-4"><i class="fa-regular fa-heart me-2 text-danger"></i>My Wishlist ({{ $wishlists->count() }} saved)</h3>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="fa fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show mb-4">
            <i class="fa fa-circle-info me-2"></i> {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($wishlists->count() > 0)
        <div class="row g-4">
            @foreach($wishlists as $wish)
                @if($product = $wish->product)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card product-card h-100 position-relative">
                            <!-- Remove Wishlist Form -->
                            <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="position-absolute top-0 end-0 m-2 z-2">
                                @csrf
                                <button type="submit" class="btn btn-light btn-sm rounded-circle shadow-sm border p-0 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" title="Remove">
                                    <i class="fa fa-xmark text-danger"></i>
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

                                <!-- Price -->
                                <div class="d-flex align-items-center gap-2 mb-3 mt-auto">
                                    <span class="fw-bold text-dark fs-5">{{ format_currency($product->discounted_price) }}</span>
                                    @if($product->discounted_price < $product->price)
                                        <span class="text-muted text-decoration-line-through small">{{ format_currency($product->price) }}</span>
                                    @endif
                                </div>

                                <!-- Move to Bag Button -->
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm w-100 font-weight-bold">
                                        <i class="fa fa-cart-plus me-1"></i> MOVE TO BAG
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @else
        <div class="text-center py-5 bg-white rounded shadow-sm">
            <i class="fa-regular fa-heart fs-1 text-muted mb-3 d-block"></i>
            <h4>Your Wishlist is empty!</h4>
            <p class="text-muted small">Save items you love by clicking the heart icon while browsing.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary px-4 py-2 mt-2 font-weight-bold">Explore Products</a>
        </div>
    @endif
</div>
@endsection

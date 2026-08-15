@extends('frontend.layouts.master')

@section('title', 'Modern Classic Luxury Apparel - ' . \App\Models\SiteSetting::get('site_name', 'The Hanger'))

@section('content')
<!-- 1. The Hanger Editorial Hero Carousel Slider -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" style="background-color: var(--th-gray-bg); border-bottom: 1px solid var(--th-gray-border);">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" style="background-color: var(--th-black); width: 28px; height: 2px;"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" style="background-color: var(--th-black); width: 28px; height: 2px;"></button>
    </div>
    <div class="carousel-inner">
        <!-- Slide 1: Summer / Autumn Editorial -->
        <div class="carousel-item active" style="padding: 100px 0 110px 0;">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6 col-md-7 text-center text-md-start">
                        <span class="text-uppercase small fw-bold text-muted d-block mb-3" style="letter-spacing: 0.2em; font-size: 0.75rem;">New Season 2026 Collection</span>
                        <h1 class="display-3 fw-bold th-serif mb-4" style="line-height: 1.08;">The Art Of<br>Modern Luxury.</h1>
                        <p class="lead text-secondary mb-5" style="font-size: 1.1rem; max-width: 520px; line-height: 1.7;">
                            Understated silhouettes, tactile natural fabrics, and uncompromising attention to tailoring. Designed for conscious living.
                        </p>
                        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-md-start">
                            <a href="{{ route('shop.index') }}" class="btn-th-solid px-5 py-3">Shop Collection</a>
                            <a href="{{ route('shop.index', ['on_sale' => 1]) }}" class="btn-th-outline px-4 py-3">Explore Deals</a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-5 d-none d-md-block text-center">
                        <div class="d-inline-block p-4 border border-dark" style="border-width: 1px !important; width: 340px; height: 440px; background-color: var(--th-white); box-shadow: 20px 20px 0px rgba(0,0,0,0.05);">
                            <div class="w-100 h-100 bg-dark text-white d-flex flex-column align-items-center justify-content-center p-4 text-center">
                                <span class="text-uppercase small fw-bold text-white-50 mb-2" style="letter-spacing: 0.2em;">Editorial</span>
                                <h3 class="th-serif text-white mb-3">Minimal Form</h3>
                                <p class="small text-white-50 mb-0">Crafted with certified organic linen & structured cotton.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2: Free Shipping & Payments Promo -->
        <div class="carousel-item" style="padding: 100px 0 110px 0;">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6 col-md-7 text-center text-md-start">
                        <span class="text-uppercase small fw-bold text-muted d-block mb-3" style="letter-spacing: 0.2em; font-size: 0.75rem;">Worldwide Seamless Shopping</span>
                        <h1 class="display-3 fw-bold th-serif mb-4" style="line-height: 1.08;">Seamless &<br>Zero-Fee Checkout.</h1>
                        <p class="lead text-secondary mb-5" style="font-size: 1.1rem; max-width: 520px; line-height: 1.7;">
                            Pay directly with zero fees using our instant UPI QR gateway, Stripe credit cards, or Cash on Delivery. Enjoy 14-day hassle-free returns.
                        </p>
                        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-md-start">
                            <a href="{{ route('shop.index') }}" class="btn-th-solid px-5 py-3">Explore All Items</a>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-5 d-none d-md-block text-center">
                        <div class="d-inline-block p-4 border border-dark" style="border-width: 1px !important; width: 340px; height: 440px; background-color: var(--th-white); box-shadow: 20px 20px 0px rgba(0,0,0,0.05);">
                            <div class="w-100 h-100 border border-dark d-flex flex-column align-items-center justify-content-center p-4 text-center">
                                <i class="fa-solid fa-qrcode text-dark mb-3" style="font-size: 5rem;"></i>
                                <span class="th-serif fw-bold fs-5 text-dark">Scan & Pay Gateway</span>
                                <small class="text-muted mt-1">Instant confirmation</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. Shop By Department Visual Cards Strip -->
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <span class="text-uppercase small fw-bold text-muted" style="letter-spacing: 0.12em;">Discover Categories</span>
            <h2 class="th-serif mb-0">Shop By Department</h2>
        </div>
        <a href="{{ route('shop.index') }}" class="btn-th-outline btn-th-sm text-decoration-none d-none d-md-inline-block">View All Departments</a>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3">
        @foreach($categories->take(6) as $cat)
            <div class="col">
                <a href="{{ route('shop.index', ['category' => $cat->id]) }}" class="d-block text-center text-dark text-decoration-none group">
                    <div class="th-card-image-wrapper mb-2" style="padding-top: 100%; border: 1px solid var(--th-gray-border);">
                        @if($cat->image)
                            <img src="{{ \Illuminate\Support\Str::startsWith($cat->image, ['http://', 'https://']) ? $cat->image : asset('storage/' . $cat->image) }}" class="img-primary" alt="{{ $cat->name }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center h-100 bg-light text-muted"><i class="fa fa-shirt fs-3"></i></div>
                        @endif
                    </div>
                    <span class="small fw-bold text-uppercase d-block" style="letter-spacing: 0.05em;">{{ $cat->name }}</span>
                    <small class="text-muted" style="font-size: 0.72rem;">{{ $cat->products_count ?? $cat->products()->count() }} items</small>
                </a>
            </div>
        @endforeach
    </div>
</div>

<!-- 3. Curated Tabbed Product Showcase (The Hanger Signature Section) -->
<section class="py-5" style="background-color: var(--th-gray-bg); border-top: 1px solid var(--th-gray-border); border-bottom: 1px solid var(--th-gray-border);">
    <div class="container">
        <div class="text-center mb-5">
            <span class="text-uppercase small fw-bold text-muted d-block mb-1" style="letter-spacing: 0.15em;">Curated Selections</span>
            <h2 class="th-serif display-5 mb-4">Featured Collections</h2>

            <!-- Interactive Tab Selectors -->
            <ul class="nav justify-content-center gap-2 border-0" id="homeTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="th-subcat-pill active border-0" id="trending-tab" data-bs-toggle="tab" data-bs-target="#trending-pane" type="button" role="tab">Trending Now</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="th-subcat-pill border-0" id="new-tab" data-bs-toggle="tab" data-bs-target="#new-pane" type="button" role="tab">New Arrivals</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="th-subcat-pill border-0" id="bestseller-tab" data-bs-toggle="tab" data-bs-target="#bestseller-pane" type="button" role="tab">Best Sellers</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="th-subcat-pill border-0 text-danger" id="sale-tab" data-bs-toggle="tab" data-bs-target="#sale-pane" type="button" role="tab">On Sale</button>
                </li>
            </ul>
        </div>

        <div class="tab-content" id="homeTabContent">
            <!-- Tab 1: Trending Now -->
            <div class="tab-pane fade show active" id="trending-pane" role="tabpanel">
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
                    @forelse($trendingProducts as $product)
                        <div class="col">
                            @include('frontend.home.partials.product_card', ['product' => $product])
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 text-muted">No products available in this collection.</div>
                    @endforelse
                </div>
            </div>

            <!-- Tab 2: New Arrivals -->
            <div class="tab-pane fade" id="new-pane" role="tabpanel">
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
                    @forelse($newArrivals ?? $trendingProducts as $product)
                        <div class="col">
                            @include('frontend.home.partials.product_card', ['product' => $product])
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 text-muted">No new arrivals at this moment.</div>
                    @endforelse
                </div>
            </div>

            <!-- Tab 3: Best Sellers -->
            <div class="tab-pane fade" id="bestseller-pane" role="tabpanel">
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
                    @forelse($bestSellers ?? $trendingProducts as $product)
                        <div class="col">
                            @include('frontend.home.partials.product_card', ['product' => $product])
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 text-muted">No products available in this collection.</div>
                    @endforelse
                </div>
            </div>

            <!-- Tab 4: On Sale -->
            <div class="tab-pane fade" id="sale-pane" role="tabpanel">
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
                    @forelse($onSaleProducts ?? $trendingProducts as $product)
                        <div class="col">
                            @include('frontend.home.partials.product_card', ['product' => $product])
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 text-muted">No discounted products currently on sale.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('shop.index') }}" class="btn-th-outline px-5 py-3">View Entire Catalog</a>
        </div>
    </div>
</section>

<!-- 4. Split Lookbook Editorial Story Banner (The Hanger Signature) -->
<section class="py-5 my-3">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="p-5 text-white d-flex flex-column justify-content-between" style="background-color: var(--th-black); min-height: 480px;">
                    <div>
                        <span class="text-uppercase small fw-bold text-white-50 d-block mb-3" style="letter-spacing: 0.2em;">Brand Story</span>
                        <h2 class="display-5 fw-bold th-serif text-white mb-4">Timeless Architecture in Everyday Fashion.</h2>
                        <p class="text-white-50 mb-4" style="line-height: 1.8; font-size: 0.95rem;">
                            We craft garments that speak through quiet confidence. Every seam, button, and cut is engineered to outlast passing trends, providing an effortless foundation for modern living.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('shop.index') }}" class="btn btn-light rounded-0 text-uppercase fw-bold px-4 py-3" style="letter-spacing: 0.1em; font-size: 0.78rem;">Discover Lookbook</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="p-5 border border-dark d-flex flex-column justify-content-between" style="min-height: 480px; background-color: var(--th-gray-bg);">
                    <div>
                        <span class="text-uppercase small fw-bold text-muted d-block mb-3" style="letter-spacing: 0.2em;">Sustainable Ethos</span>
                        <h2 class="display-5 fw-bold th-serif text-dark mb-4">Ethically Sourced & Consciously Made.</h2>
                        <p class="text-secondary mb-4" style="line-height: 1.8; font-size: 0.95rem;">
                            100% natural organic cotton, traceably sourced wools, and carbon-neutral express packaging. Experience luxury with peace of mind.
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('shop.index', ['on_sale' => 1]) }}" class="btn-th-solid px-4 py-3">Explore Sustainable Deals</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. The Hanger 4-Item Value Proposition Bar -->
<section class="py-5 border-top border-bottom" style="background-color: var(--th-white);">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3">
                <div class="p-3">
                    <i class="fa-solid fa-truck-fast fs-2 mb-3 text-dark"></i>
                    <h6 class="text-uppercase fw-bold small mb-1" style="letter-spacing: 0.08em;">Free Worldwide Express</h6>
                    <p class="text-muted small mb-0">On all orders over {{ format_currency(500) }}</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3">
                    <i class="fa-solid fa-rotate-left fs-2 mb-3 text-dark"></i>
                    <h6 class="text-uppercase fw-bold small mb-1" style="letter-spacing: 0.08em;">14-Day Easy Returns</h6>
                    <p class="text-muted small mb-0">Hassle-free direct doorstep returns</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3">
                    <i class="fa-solid fa-shield-halved fs-2 mb-3 text-dark"></i>
                    <h6 class="text-uppercase fw-bold small mb-1" style="letter-spacing: 0.08em;">100% Authentic Products</h6>
                    <p class="text-muted small mb-0">Certified brand original guarantees</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3">
                    <i class="fa-solid fa-headset fs-2 mb-3 text-dark"></i>
                    <h6 class="text-uppercase fw-bold small mb-1" style="letter-spacing: 0.08em;">24/7 Priority Support</h6>
                    <p class="text-muted small mb-0">Dedicated concierge assistance</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. Customer Testimonials Section -->
@if(isset($latestReviews) && $latestReviews->count() > 0)
    <section class="py-5" style="background-color: var(--th-gray-bg);">
        <div class="container">
            <div class="text-center mb-5">
                <span class="text-uppercase small fw-bold text-muted d-block mb-1" style="letter-spacing: 0.15em;">Loved by Customers</span>
                <h2 class="th-serif display-6 mb-0">What Our Buyers Say</h2>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                @foreach($latestReviews->take(3) as $rev)
                    <div class="col">
                        <div class="p-4 bg-white border h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="text-warning small mb-3">
                                    @for($s = 1; $s <= 5; $s++)
                                        <i class="fa {{ $s <= $rev->rating ? 'fa-star' : 'fa-star text-muted text-opacity-25' }}"></i>
                                    @endfor
                                </div>
                                <p class="text-secondary small fst-italic mb-3" style="line-height: 1.7;">"{{ $rev->review }}"</p>
                            </div>
                            <div class="border-top pt-2 d-flex justify-content-between align-items-center">
                                <span class="fw-bold small text-dark">{{ $rev->user->name ?? 'Verified Customer' }}</span>
                                <small class="text-muted">{{ $rev->product->name ?? 'Product' }}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection

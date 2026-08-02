@extends('frontend.layouts.master')

@section('title', 'Shop Online Products & Apparel')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb & Top Bar -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold text-dark mb-1">Explore Products</h3>
            <p class="text-muted small mb-0">Showing {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} of {{ $totalProductsCount }} products</p>
        </div>

        <!-- Sorting Dropdown -->
        <form action="{{ route('shop.index') }}" method="GET" class="d-flex align-items-center gap-2">
            @foreach(request()->except(['sort', 'page']) as $k => $v)
                @if(is_array($v))
                    @foreach($v as $val)
                        <input type="hidden" name="{{ $k }}[]" value="{{ $val }}">
                    @endforeach
                @else
                    <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                @endif
            @endforeach

            <label for="sort" class="form-label me-1 mb-0 text-nowrap small font-weight-bold text-muted">Sort By:</label>
            <select name="sort" id="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Relevance / Latest</option>
                <option value="price_low_high" {{ request('sort') == 'price_low_high' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_high_low" {{ request('sort') == 'price_high_low' ? 'selected' : '' }}>Price: High to Low</option>
                <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Customer Rating</option>
            </select>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="fa fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- AJIO Faceted Filters Sidebar -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm p-3 bg-white mb-4 sticky-top" style="top: 90px; z-index: 1000;">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fa fa-sliders me-2 text-primary"></i>Filters</h5>
                    @if(request()->hasAny(['search', 'category', 'subcategory', 'brands', 'min_price', 'max_price', 'on_sale', 'in_stock']))
                        <a href="{{ route('shop.index') }}" class="btn btn-link btn-sm text-danger text-decoration-none p-0">Clear All</a>
                    @endif
                </div>

                <form action="{{ route('shop.index') }}" method="GET">
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif

                    <!-- Filter 1: Categories -->
                    <div class="mb-4">
                        <label class="form-label font-weight-bold text-dark text-uppercase small">Categories</label>
                        <div class="d-flex flex-column gap-2 max-h-40 overflow-y-auto">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="category" id="cat_all" value="" {{ !request('category') ? 'checked' : '' }} onchange="this.form.submit()">
                                <label class="form-check-label small" for="cat_all">All Categories</label>
                            </div>
                            @foreach($categories as $cat)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="category" id="cat_{{ $cat->id }}" value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'checked' : '' }} onchange="this.form.submit()">
                                    <label class="form-check-label small" for="cat_{{ $cat->id }}">{{ $cat->name }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Filter 2: Brands -->
                    <div class="mb-4 border-top pt-3">
                        <label class="form-label font-weight-bold text-dark text-uppercase small">Brands</label>
                        <div class="d-flex flex-column gap-2" style="max-height: 180px; overflow-y: auto;">
                            @foreach($brands as $brand)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="brands[]" id="brand_{{ $brand->id }}" value="{{ $brand->id }}" {{ is_array(request('brands')) && in_array($brand->id, request('brands')) ? 'checked' : '' }} onchange="this.form.submit()">
                                    <label class="form-check-label small" for="brand_{{ $brand->id }}">{{ $brand->name }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Filter 3: Price Range -->
                    <div class="mb-4 border-top pt-3">
                        <label class="form-label font-weight-bold text-dark text-uppercase small">Price Range ({{ currency_symbol() }})</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="form-control form-control-sm" placeholder="Min" value="{{ request('min_price') }}">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="form-control form-control-sm" placeholder="Max" value="{{ request('max_price') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Filter 4: Switches -->
                    <div class="mb-4 border-top pt-3">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="on_sale" id="on_sale" value="1" {{ request('on_sale') ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="form-check-label small font-weight-bold text-danger" for="on_sale">Discounted Items Only</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="in_stock" id="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }} onchange="this.form.submit()">
                            <label class="form-check-label small font-weight-bold" for="in_stock">In Stock Only</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm w-100 font-weight-bold"><i class="fa fa-filter me-1"></i> Apply Filters</button>
                </form>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-lg-9">
            <div class="row g-4">
                @forelse($products as $product)
                    <div class="col-6 col-md-4">
                        <div class="card product-card h-100 position-relative">
                            <!-- Discount Badge -->
                            @if($product->discount_percentage > 0)
                                <span class="badge-discount position-absolute top-0 start-0 m-2 z-2">
                                    {{ $product->discount_percentage }}% OFF
                                </span>
                            @endif

                            <!-- Wishlist Button -->
                            <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="position-absolute top-0 end-0 m-2 z-2">
                                @csrf
                                <button type="submit" class="btn btn-light btn-sm rounded-circle shadow-sm border p-0 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" title="Wishlist">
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
                    <div class="col-12 text-center py-5 text-muted">
                        <i class="fa fa-box-open fs-1 text-muted mb-3 d-block"></i>
                        <h5>No products found matching your active filters.</h5>
                        <p class="small">Try clearing search or filters to see more results.</p>
                        <a href="{{ route('shop.index') }}" class="btn btn-primary btn-sm mt-2">Reset All Filters</a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="mt-4 d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

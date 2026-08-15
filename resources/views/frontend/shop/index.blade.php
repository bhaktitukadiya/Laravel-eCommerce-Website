@extends('frontend.layouts.master')

@section('title', ($activeCategory->name ?? 'Shop Catalog') . ' - ' . \App\Models\SiteSetting::get('site_name', 'The Hanger'))

@section('content')
<!-- 1. Category Hero Subheader (Matching The Hanger Category Banner) -->
<section class="th-category-hero">
    <div class="container">
        <!-- Breadcrumbs -->
        <div class="th-breadcrumbs">
            <a href="{{ route('home') }}">Home</a>
            <span class="mx-2">/</span>
            <a href="{{ route('shop.index') }}">Shop</a>
            @if(isset($activeCategory) && $activeCategory)
                <span class="mx-2">/</span>
                <span class="text-dark">{{ $activeCategory->name }}</span>
            @endif
            @if(isset($activeSubCategory) && $activeSubCategory)
                <span class="mx-2">/</span>
                <span class="text-dark">{{ $activeSubCategory->name }}</span>
            @endif
        </div>

        <!-- Large Category Title -->
        <h1 class="th-category-title">
            @if(isset($activeSubCategory) && $activeSubCategory)
                {{ $activeSubCategory->name }}
            @elseif(isset($activeCategory) && $activeCategory)
                {{ $activeCategory->name }}
            @elseif(request('on_sale'))
                Sale & Special Offers
            @elseif(request('search'))
                Search: "{{ request('search') }}"
            @else
                Shop All Collections
            @endif
        </h1>

        <!-- Category Description -->
        <p class="th-category-desc">
            @if(isset($activeCategory) && $activeCategory)
                Discover our curated collection of high-quality {{ strtolower($activeCategory->name) }}, crafted with precision, minimalist aesthetics, and timeless functionality.
            @else
                Elevate your everyday wardrobe with our thoughtfully designed modern apparel, footwear, and lifestyle goods.
            @endif
        </p>

        <!-- Subcategory Navigation Pills (The Hanger Signature) -->
        <div class="th-subcategory-nav">
            @if(isset($activeCategory) && $activeCategory)
                <a href="{{ route('shop.index', ['category' => $activeCategory->id]) }}" class="th-subcat-pill {{ !request('subcategory') ? 'active' : '' }}">
                    All {{ $activeCategory->name }}
                </a>
                @foreach($activeCategory->subCategories as $sub)
                    <a href="{{ route('shop.index', ['category' => $activeCategory->id, 'subcategory' => $sub->id]) }}" class="th-subcat-pill {{ request('subcategory') == $sub->id ? 'active' : '' }}">
                        {{ $sub->name }}
                    </a>
                @endforeach
            @else
                <a href="{{ route('shop.index') }}" class="th-subcat-pill {{ !request('category') ? 'active' : '' }}">
                    All Products
                </a>
                @foreach($categories->take(8) as $cat)
                    <a href="{{ route('shop.index', ['category' => $cat->id]) }}" class="th-subcat-pill {{ request('category') == $cat->id ? 'active' : '' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            @endif
        </div>
    </div>
</section>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-dark alert-dismissible fade show mb-4 rounded-0" role="alert">
            <i class="fa fa-circle-check me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- 2. Controls & Filter Bar -->
    <div class="th-controls-bar">
        <!-- Left: Filters Button + Active Filter Chips -->
        <div class="d-flex align-items-center flex-wrap gap-2">
            @php
                $activeFilterCount = (request()->filled('category') ? 1 : 0)
                    + (request()->filled('subcategory') ? 1 : 0)
                    + (is_array(request('brands')) ? count(request('brands')) : 0)
                    + (request()->filled('min_price') ? 1 : 0)
                    + (request()->filled('max_price') ? 1 : 0)
                    + (request()->filled('on_sale') ? 1 : 0)
                    + (request()->filled('in_stock') ? 1 : 0)
                    + (request()->filled('search') ? 1 : 0);
            @endphp

            <button class="th-filter-trigger-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterDrawer" aria-controls="filterDrawer">
                <i class="fa-solid fa-sliders"></i>
                <span>Filters</span>
                @if($activeFilterCount > 0)
                    <span class="badge bg-black text-white ms-1 rounded-pill" style="font-size: 0.65rem;">{{ $activeFilterCount }}</span>
                @endif
            </button>

            <!-- Active Filter Chips -->
            @if(request('category') && isset($activeCategory))
                <span class="badge bg-light text-dark border rounded-0 p-2 small">
                    Category: {{ $activeCategory->name }}
                    <a href="{{ route('shop.index', request()->except('category', 'subcategory', 'page')) }}" class="text-danger ms-1 text-decoration-none">&times;</a>
                </span>
            @endif

            @if(request('subcategory') && isset($activeSubCategory))
                <span class="badge bg-light text-dark border rounded-0 p-2 small">
                    Subcategory: {{ $activeSubCategory->name }}
                    <a href="{{ route('shop.index', request()->except('subcategory', 'page')) }}" class="text-danger ms-1 text-decoration-none">&times;</a>
                </span>
            @endif

            @if(request('on_sale'))
                <span class="badge bg-light text-dark border rounded-0 p-2 small">
                    On Sale Only
                    <a href="{{ route('shop.index', request()->except('on_sale', 'page')) }}" class="text-danger ms-1 text-decoration-none">&times;</a>
                </span>
            @endif

            @if(request('in_stock'))
                <span class="badge bg-light text-dark border rounded-0 p-2 small">
                    In Stock Only
                    <a href="{{ route('shop.index', request()->except('in_stock', 'page')) }}" class="text-danger ms-1 text-decoration-none">&times;</a>
                </span>
            @endif

            @if($activeFilterCount > 0)
                <a href="{{ route('shop.index') }}" class="small text-danger text-uppercase fw-bold text-decoration-underline ms-2" style="font-size: 0.72rem; letter-spacing: 0.05em;">Clear All</a>
            @endif
        </div>

        <!-- Center: Results Counter -->
        <div class="text-muted small text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">
            Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ $totalProductsCount }} items
        </div>

        <!-- Right: Layout Switcher & Sorting Selector -->
        <div class="d-flex align-items-center gap-3">
            <!-- Grid Column Switchers -->
            <div class="th-grid-switcher d-none d-md-flex">
                <button type="button" class="th-grid-btn" onclick="setGridColumns(2)" title="2 Columns"><i class="fa-solid fa-table-cells-large"></i></button>
                <button type="button" class="th-grid-btn" onclick="setGridColumns(3)" title="3 Columns"><i class="fa-solid fa-grip"></i></button>
                <button type="button" class="th-grid-btn active" onclick="setGridColumns(4)" title="4 Columns"><i class="fa-solid fa-border-all"></i></button>
            </div>

            <!-- Sorting Dropdown -->
            <form action="{{ route('shop.index') }}" method="GET" class="d-flex align-items-center m-0">
                @foreach(request()->except(['sort', 'page']) as $k => $v)
                    @if(is_array($v))
                        @foreach($v as $val)
                            <input type="hidden" name="{{ $k }}[]" value="{{ $val }}">
                        @endforeach
                    @else
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endif
                @endforeach

                <select name="sort" class="form-select form-select-sm rounded-0 border-dark" onchange="this.form.submit()" style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; padding-right: 30px;">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Default / Latest</option>
                    <option value="price_low_high" {{ request('sort') == 'price_low_high' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high_low" {{ request('sort') == 'price_high_low' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Average Rating</option>
                </select>
            </form>
        </div>
    </div>

    <!-- 3. The Hanger Product Grid -->
    <div id="productGrid" class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
        @forelse($products as $product)
            <div class="col">
                <div class="th-product-card">
                    <!-- Image Wrapper with Secondary Hover Flip -->
                    <div class="th-card-image-wrapper">
                        <!-- Badges -->
                        @if($product->discount_percentage > 0)
                            <span class="th-badge th-badge-discount">-{{ $product->discount_percentage }}% OFF</span>
                        @elseif($product->quantity <= 0)
                            <span class="th-badge bg-secondary text-white">Sold Out</span>
                        @endif

                        <!-- Floating Wishlist Heart Button -->
                        <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="th-wishlist-btn" title="Save to Wishlist">
                                <i class="fa-regular fa-heart"></i>
                            </button>
                        </form>

                        <!-- Product Main & Secondary Flip Images -->
                        <a href="{{ route('shop.show', $product->id) }}">
                            @php
                                $mainImg = $product->image ? (\Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . $product->image)) : asset('admin/img/placeholder.png');
                                $secImg = ($product->images && $product->images->first()) ? asset('storage/' . $product->images->first()->image_path) : $mainImg;
                            @endphp
                            <img src="{{ $mainImg }}" class="img-primary" alt="{{ $product->name }}">
                            <img src="{{ $secImg }}" class="img-hover-reveal" alt="{{ $product->name }}">
                        </a>

                        <!-- Hover Action Bar (Quick View + Add To Bag) -->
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
                                    <i class="fa-solid fa-cart-plus"></i> Add To Bag
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Product Meta -->
                    <div>
                        <small class="th-card-brand">{{ $product->brand->name ?? 'Apparel' }}</small>
                        <h6 class="th-card-title mb-1">
                            <a href="{{ route('shop.show', $product->id) }}" class="text-dark">{{ $product->name }}</a>
                        </h6>

                        <!-- Rating Stars -->
                        <div class="d-flex align-items-center gap-1 mb-1 text-warning" style="font-size: 0.7rem;">
                            @for($s = 1; $s <= 5; $s++)
                                <i class="fa {{ $s <= round($product->reviews->avg('rating') ?: 5) ? 'fa-star' : 'fa-star text-muted text-opacity-25' }}"></i>
                            @endfor
                            <span class="text-muted ms-1">({{ $product->reviews->count() }})</span>
                        </div>

                        <!-- Price Breakdown -->
                        <div class="th-card-price">
                            <span>{{ format_currency($product->discounted_price) }}</span>
                            @if($product->discounted_price < $product->price)
                                <span class="original-price">{{ format_currency($product->price) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="fa-solid fa-boxes-stacked fs-1 text-muted mb-3 d-block"></i>
                <h4 class="th-serif">No Products Found</h4>
                <p class="text-muted small">We couldn't find any products matching your current filters.</p>
                <a href="{{ route('shop.index') }}" class="btn-th-solid mt-2" style="width: auto;">Reset All Filters</a>
            </div>
        @endforelse
    </div>

    <!-- 4. The Hanger Pagination -->
    @if($products->hasPages())
        <div class="d-flex justify-content-center pt-4 border-top">
            {{ $products->links() }}
        </div>
    @endif
</div>

<!-- 5. The Hanger Left Slide-Out Offcanvas Filter Drawer -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="filterDrawer" aria-labelledby="filterDrawerLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="filterDrawerLabel">Filter Products</h5>
        <button type="button" class="th-close-btn" data-bs-dismiss="offcanvas" aria-label="Close"><i class="fa fa-xmark"></i></button>
    </div>
    <div class="offcanvas-body d-flex flex-column h-100">
        <form action="{{ route('shop.index') }}" method="GET" class="flex-grow-1 overflow-y-auto pe-1">
            @if(request('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
            @endif

            <!-- Filter: Department Categories -->
            <div class="mb-4">
                <div class="th-filter-heading">Departments</div>
                <div class="d-flex flex-column gap-2 max-h-40 overflow-y-auto">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="category" id="fcat_all" value="" {{ !request('category') ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="fcat_all">All Departments</label>
                    </div>
                    @foreach($categories as $cat)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="category" id="fcat_{{ $cat->id }}" value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'checked' : '' }}>
                            <label class="form-check-label small" for="fcat_{{ $cat->id }}">{{ $cat->name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Filter: Brands -->
            <div class="mb-4">
                <div class="th-filter-heading">Brands</div>
                <div class="d-flex flex-column gap-2" style="max-height: 180px; overflow-y: auto;">
                    @foreach($brands as $brand)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="brands[]" id="fbrand_{{ $brand->id }}" value="{{ $brand->id }}" {{ is_array(request('brands')) && in_array($brand->id, request('brands')) ? 'checked' : '' }}>
                            <label class="form-check-label small" for="fbrand_{{ $brand->id }}">{{ $brand->name }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Filter: Price Range -->
            <div class="mb-4">
                <div class="th-filter-heading">Price Range ({{ currency_symbol() }})</div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="small text-muted mb-1">Min Price</label>
                        <input type="number" name="min_price" class="form-control rounded-0 form-control-sm" placeholder="0" value="{{ request('min_price') }}">
                    </div>
                    <div class="col-6">
                        <label class="small text-muted mb-1">Max Price</label>
                        <input type="number" name="max_price" class="form-control rounded-0 form-control-sm" placeholder="1000" value="{{ request('max_price') }}">
                    </div>
                </div>
            </div>

            <!-- Filter: Stock & Sale Toggles -->
            <div class="mb-4">
                <div class="th-filter-heading">Availability & Status</div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="on_sale" id="fon_sale" value="1" {{ request('on_sale') ? 'checked' : '' }}>
                    <label class="form-check-label small fw-bold text-danger" for="fon_sale">Discounted Items Only</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="in_stock" id="fin_stock" value="1" {{ request('in_stock') ? 'checked' : '' }}>
                    <label class="form-check-label small fw-bold" for="fin_stock">In Stock Only</label>
                </div>
            </div>

            <!-- Apply & Clear Buttons -->
            <div class="d-flex flex-column gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn-th-solid w-100">Apply Filters</button>
                <a href="{{ route('shop.index') }}" class="btn-th-outline text-center text-decoration-none w-100">Reset Filters</a>
            </div>
        </form>
    </div>
</div>

<script>
    // Grid Column Switcher Handler
    function setGridColumns(cols) {
        const grid = document.getElementById('productGrid');
        const buttons = document.querySelectorAll('.th-grid-btn');
        
        buttons.forEach(btn => btn.classList.remove('active'));
        event.currentTarget.classList.add('active');

        grid.className = 'row g-4 mb-5';
        if (cols === 2) {
            grid.classList.add('row-cols-2');
        } else if (cols === 3) {
            grid.classList.add('row-cols-2', 'row-cols-md-3');
        } else {
            grid.classList.add('row-cols-2', 'row-cols-md-3', 'row-cols-lg-4');
        }
    }
</script>
@endsection

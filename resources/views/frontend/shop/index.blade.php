@extends('frontend.layouts.master')

@section('title', ($activeCategory->name ?? 'Shop Catalog') . ' - ' . \App\Models\SiteSetting::get('site_name', 'YourWish'))

@section('content')
<!-- 1. Category Hero Subheader (Matching The YourWish Category Banner) -->
<section class="th-category-hero">
    <div class="container">
        @php
            $searchTerm = trim((string)request('search', request('q', request('keyword', ''))));
            $shopBreadcrumbs = ['Shop' => route('shop.index')];
            if (isset($activeCategory) && $activeCategory) {
                if (isset($activeSubCategory) && $activeSubCategory) {
                    $shopBreadcrumbs[$activeCategory->name] = route('shop.index', ['category' => $activeCategory->id]);
                    $shopBreadcrumbs[$activeSubCategory->name] = null;
                } else {
                    $shopBreadcrumbs[$activeCategory->name] = null;
                }
            } elseif ($searchTerm !== '') {
                $shopBreadcrumbs['Search: "' . $searchTerm . '"'] = null;
            } elseif (request('on_sale')) {
                $shopBreadcrumbs['Sale & Offers'] = null;
            }
        @endphp
        @include('frontend.layouts.breadcrumbs', ['items' => $shopBreadcrumbs])

        <!-- Large Category Title -->
        <h1 class="th-category-title">
            @if(isset($activeSubCategory) && $activeSubCategory)
                {{ $activeSubCategory->name }}
            @elseif(isset($activeCategory) && $activeCategory)
                {{ $activeCategory->name }}
            @elseif(request('on_sale'))
                Sale & Special Offers
            @elseif($searchTerm !== '')
                Search: "{{ $searchTerm }}"
            @else
                Shop All Collections
            @endif
        </h1>

        <!-- Category Description -->
        <p class="th-category-desc">
            @if(isset($activeCategory) && $activeCategory)
                Discover our curated collection of high-quality {{ strtolower($activeCategory->name) }}, crafted with precision, minimalist aesthetics, and timeless functionality.
            @elseif($searchTerm !== '')
                Showing results matching "<strong>{{ $searchTerm }}</strong>" ({{ $totalProductsCount }} {{ \Illuminate\Support\Str::plural('product', $totalProductsCount) }} found).
                <span class="d-block mt-2">
                    <a href="{{ route('shop.index') }}" class="btn btn-sm btn-outline-dark rounded-0 px-3"><i class="fa fa-xmark me-1"></i> Clear Search</a>
                </span>
            @else
                Elevate your everyday wardrobe with our thoughtfully designed modern apparel, footwear, and lifestyle goods.
            @endif
        </p>

        <!-- Subcategory Navigation Pills (The YourWish Signature) -->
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

        <!-- Category Visual Promo Banner -->
        @if(isset($activeCategory) && ($activeCategory->banner_image_url || $activeCategory->image_url))
            <div class="th-category-banner">
                <img src="{{ $activeCategory->banner_image_url ?: $activeCategory->image_url }}" alt="{{ $activeCategory->name }}">
            </div>
        @endif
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
            Showing <span id="thFirstCount">{{ $products->firstItem() ?? 0 }}</span>–<span id="thLastCount">{{ $products->lastItem() ?? 0 }}</span> of <span id="thTotalCount">{{ $totalProductsCount }}</span> items
        </div>

        <!-- Right: Layout Switcher & Sorting Selector -->
        <div class="d-flex align-items-center gap-3">
            <!-- Grid Column Switchers -->
            <div class="th-grid-switcher d-none d-md-flex" role="group" aria-label="Product Grid Columns">
                <!-- 1st Icon: 2 Columns (2 Products per Row) -->
                <button type="button" class="th-grid-btn" data-cols="2" onclick="setGridColumns(2, this)" title="2 Products Per Row">
                    <svg width="15" height="15" viewBox="0 0 16 16" fill="currentColor">
                        <rect x="1" y="1" width="6" height="14" rx="1"/>
                        <rect x="9" y="1" width="6" height="14" rx="1"/>
                    </svg>
                </button>

                <!-- 2nd Icon: 3 Columns (3 Products per Row) -->
                <button type="button" class="th-grid-btn" data-cols="3" onclick="setGridColumns(3, this)" title="3 Products Per Row">
                    <svg width="15" height="15" viewBox="0 0 16 16" fill="currentColor">
                        <rect x="1" y="1" width="3.6" height="14" rx="0.8"/>
                        <rect x="6.2" y="1" width="3.6" height="14" rx="0.8"/>
                        <rect x="11.4" y="1" width="3.6" height="14" rx="0.8"/>
                    </svg>
                </button>

                <!-- 3rd Icon: 4 Columns (4 Products per Row) -->
                <button type="button" class="th-grid-btn active" data-cols="4" onclick="setGridColumns(4, this)" title="4 Products Per Row">
                    <svg width="15" height="15" viewBox="0 0 16 16" fill="currentColor">
                        <rect x="0.5" y="1" width="2.6" height="14" rx="0.5"/>
                        <rect x="4.5" y="1" width="2.6" height="14" rx="0.5"/>
                        <rect x="8.5" y="1" width="2.6" height="14" rx="0.5"/>
                        <rect x="12.5" y="1" width="2.6" height="14" rx="0.5"/>
                    </svg>
                </button>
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

    <!-- 3. The YourWish Product Grid -->
    <div id="productGrid" class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 mb-4">
        @forelse($products as $product)
            @include('frontend.shop.partials.product_card', ['product' => $product])
        @empty
            <div class="col-12 text-center py-5">
                <i class="fa-solid fa-boxes-stacked fs-1 text-muted mb-3 d-block"></i>
                <h4 class="th-serif">{{ $searchTerm !== '' ? 'No Products Found for "' . $searchTerm . '"' : 'No Products Found' }}</h4>
                <p class="text-muted small">
                    @if($searchTerm !== '')
                        We couldn't find any products matching your search term. Try searching with different keywords, brand name, or browsing departments below.
                    @else
                        We couldn't find any products matching your current filters.
                    @endif
                </p>
                <a href="{{ route('shop.index') }}" class="btn-th-solid mt-2" style="width: auto;">View All Products</a>
            </div>
        @endforelse
    </div>

    <!-- 4. Infinite Scroll Sentinel & Status Indicators -->
    <div id="infiniteScrollContainer" class="py-3 text-center">
        <!-- Loading Spinner -->
        <div id="infiniteScrollLoader" class="d-none align-items-center justify-content-center gap-2 py-3">
            <div class="spinner-border spinner-border-sm text-dark" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <span class="small text-uppercase fw-semibold text-muted" style="letter-spacing: 0.05em; font-size: 0.75rem;">Loading more products...</span>
        </div>

        <!-- End of Catalog Message -->
        <div id="infiniteScrollEnd" class="{{ $products->hasMorePages() || $products->isEmpty() ? 'd-none' : '' }} py-3 text-muted small text-uppercase" style="letter-spacing: 0.05em; font-size: 0.75rem;">
            <i class="fa-solid fa-check me-1"></i> You have viewed all {{ $totalProductsCount }} products
        </div>

        <!-- Error & Retry Notice -->
        <div id="infiniteScrollError" class="d-none py-3">
            <p class="text-danger small mb-2">Could not load more items.</p>
            <button type="button" id="infiniteScrollRetryBtn" class="btn btn-sm btn-outline-dark rounded-0 px-3">Try Again</button>
        </div>

        <!-- Sentinel for Intersection Observer -->
        <div id="infiniteScrollSentinel" style="height: 20px;"></div>
    </div>
</div>

<!-- 5. The YourWish Left Slide-Out Offcanvas Filter Drawer -->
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
            @if($searchTerm !== '')
                <input type="hidden" name="search" value="{{ $searchTerm }}">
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
    // Grid Column Switcher Handler (2, 3, or 4 products per row)
    function setGridColumns(cols, el) {
        const grid = document.getElementById('productGrid');
        if (!grid) return;

        const buttons = document.querySelectorAll('.th-grid-btn');
        buttons.forEach(btn => btn.classList.remove('active'));

        if (el) {
            el.classList.add('active');
        } else {
            const targetBtn = document.querySelector(`.th-grid-btn[data-cols="${cols}"]`);
            if (targetBtn) targetBtn.classList.add('active');
        }

        if (cols === 2) {
            grid.className = 'row row-cols-1 row-cols-sm-2 g-4 mb-4';
        } else if (cols === 3) {
            grid.className = 'row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4 mb-4';
        } else {
            grid.className = 'row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 mb-4';
        }

        try {
            localStorage.setItem('th_shop_grid_cols', cols);
        } catch(e) {}
    }

    document.addEventListener('DOMContentLoaded', function() {
        try {
            const savedCols = localStorage.getItem('th_shop_grid_cols');
            if (savedCols) {
                setGridColumns(parseInt(savedCols, 10));
            }
        } catch(e) {}
    });

    // ─── Infinite Scroll & Dynamic Data Append ─────────────────────────────
    (function () {
        let nextPageUrl = @json($products->nextPageUrl());
        let hasMorePages = @json($products->hasMorePages());
        let isLoading = false;

        const gridEl = document.getElementById('productGrid');
        const loaderEl = document.getElementById('infiniteScrollLoader');
        const endEl = document.getElementById('infiniteScrollEnd');
        const errorEl = document.getElementById('infiniteScrollError');
        const retryBtn = document.getElementById('infiniteScrollRetryBtn');
        const sentinelEl = document.getElementById('infiniteScrollSentinel');
        const lastCountEl = document.getElementById('thLastCount');
        const totalCountEl = document.getElementById('thTotalCount');

        async function loadMoreProducts() {
            if (!hasMorePages || !nextPageUrl || isLoading) return;

            isLoading = true;
            if (loaderEl) {
                loaderEl.classList.remove('d-none');
                loaderEl.classList.add('d-flex');
            }
            if (errorEl) {
                errorEl.classList.add('d-none');
            }

            try {
                const response = await fetch(nextPageUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();

                if (data.html && gridEl) {
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = data.html;
                    while (tempDiv.firstChild) {
                        gridEl.appendChild(tempDiv.firstChild);
                    }
                }

                nextPageUrl = data.next_page_url;
                hasMorePages = data.has_more;

                if (lastCountEl && data.last_item !== undefined) {
                    lastCountEl.innerText = data.last_item;
                }
                if (totalCountEl && data.total !== undefined) {
                    totalCountEl.innerText = data.total;
                }

                if (!hasMorePages) {
                    if (observer && sentinelEl) {
                        observer.unobserve(sentinelEl);
                    }
                    if (endEl) {
                        endEl.classList.remove('d-none');
                    }
                }
            } catch (err) {
                console.error('Failed to load more products:', err);
                if (errorEl) {
                    errorEl.classList.remove('d-none');
                }
            } finally {
                isLoading = false;
                if (loaderEl) {
                    loaderEl.classList.add('d-none');
                    loaderEl.classList.remove('d-flex');
                }
            }
        }

        if (retryBtn) {
            retryBtn.addEventListener('click', () => {
                loadMoreProducts();
            });
        }

        let observer = null;
        if ('IntersectionObserver' in window && sentinelEl) {
            observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && hasMorePages && !isLoading) {
                        loadMoreProducts();
                    }
                });
            }, {
                rootMargin: '300px' // Load 300px before reaching the bottom
            });

            if (hasMorePages) {
                observer.observe(sentinelEl);
            }
        } else {
            // Scroll fallback
            window.addEventListener('scroll', () => {
                if (!hasMorePages || isLoading) return;
                const scrollPosition = window.innerHeight + window.scrollY;
                const threshold = document.documentElement.offsetHeight - 400;
                if (scrollPosition >= threshold) {
                    loadMoreProducts();
                }
            }, { passive: true });
        }
    })();
</script>
@endsection

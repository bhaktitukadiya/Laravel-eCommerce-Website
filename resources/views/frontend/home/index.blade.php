@extends('frontend.layouts.master')

@section('title', 'Modern Classic Luxury Apparel - ' . \App\Models\SiteSetting::get('site_name', 'The Hanger'))

@section('content')
<!-- 1. YOURWISH-Style Dynamic Hero Carousel Slider -->
<style>
    .yourwish-slider-container {
        position: relative;
        width: 100%;
        overflow: hidden;
        background-color: #111827;
        user-select: none;
    }
    .yourwish-slider-track {
        display: flex;
        flex-wrap: nowrap;
        transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        width: 100%;
        will-change: transform;
    }
    .yourwish-slide-item {
        flex: 0 0 100%;
        width: 100%;
        min-width: 100%;
        max-width: 100%;
        min-height: 540px;
        position: relative;
        display: flex;
        align-items: center;
        overflow: hidden;
    }
    .yourwish-slide-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
    }
    .yourwish-slide-bg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }
    .yourwish-slide-overlay-dark {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, rgba(17, 24, 39, 0.94) 0%, rgba(17, 24, 39, 0.75) 40%, rgba(17, 24, 39, 0.2) 75%, rgba(17, 24, 39, 0) 100%);
    }
    .yourwish-slide-overlay-light {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, rgba(255, 255, 255, 0.98) 0%, rgba(255, 255, 255, 0.9) 35%, rgba(255, 255, 255, 0.4) 65%, rgba(255, 255, 255, 0) 100%);
    }
    .yourwish-slide-content {
        position: relative;
        z-index: 5;
        padding-top: 80px;
        padding-bottom: 80px;
    }
    .yourwish-badge-pill {
        background-color: rgba(17, 24, 39, 0.85);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(8px);
        font-weight: 700;
        font-size: 0.72rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        padding: 6px 16px;
        border-radius: 2px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }
    .yourwish-badge-pill-dark {
        background-color: #111827;
        color: #ffffff;
        border: 1px solid #111827;
        font-weight: 700;
        font-size: 0.72rem;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        padding: 6px 16px;
        border-radius: 2px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }
    .yourwish-slide-title {
        font-family: 'Playfair Display', Georgia, 'Times New Roman', serif;
        font-weight: 700;
        font-size: clamp(2.4rem, 5.5vw, 4.2rem);
        text-transform: uppercase;
        color: #ffffff;
        letter-spacing: -0.01em;
        line-height: 1.06;
        text-shadow: 0 4px 24px rgba(0,0,0,0.5);
    }
    .yourwish-slide-subtitle {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        font-weight: 600;
        font-size: clamp(0.95rem, 1.8vw, 1.2rem);
        color: #f8fafc;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        text-shadow: 0 2px 10px rgba(0,0,0,0.4);
    }
    .yourwish-slide-desc-dark {
        color: #1f2937 !important;
        font-weight: 500;
        font-size: 0.95rem;
        line-height: 1.6;
        text-shadow: none;
    }
    .yourwish-btn-primary {
        background: #111827;
        color: #ffffff !important;
        border: 1.5px solid #111827;
        font-weight: 700;
        font-size: 0.82rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        padding: 14px 34px;
        border-radius: 0;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.25s ease;
        text-decoration: none;
    }
    .yourwish-btn-primary:hover {
        background: #000000;
        border-color: #000000;
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.55);
    }
    .yourwish-btn-secondary-dark {
        background: transparent !important;
        color: #111827 !important;
        border: 1.5px solid #111827 !important;
        font-weight: 700;
        font-size: 0.82rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        padding: 14px 28px;
        border-radius: 0;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.25s ease;
        text-decoration: none;
    }
    .yourwish-btn-secondary-dark:hover {
        background: #111827 !important;
        color: #ffffff !important;
        transform: translateY(-2px);
    }
    .yourwish-btn-secondary-light {
        background: rgba(255, 255, 255, 0.12) !important;
        backdrop-filter: blur(10px);
        color: #ffffff !important;
        border: 1.5px solid rgba(255, 255, 255, 0.5) !important;
        font-weight: 700;
        font-size: 0.82rem;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        padding: 14px 28px;
        border-radius: 0;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.25s ease;
        text-decoration: none;
    }
    .yourwish-btn-secondary-light:hover {
        background: rgba(255, 255, 255, 0.3) !important;
        border-color: #ffffff !important;
        transform: translateY(-2px);
    }
    .yourwish-nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 10;
        width: 46px;
        height: 46px;
        border-radius: 50%;
        background-color: rgba(0, 0, 0, 0.42);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255,255,255,0.22);
        box-shadow: 0 4px 16px rgba(0,0,0,0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.25s ease;
        color: #ffffff;
        font-size: 0.95rem;
    }
    .yourwish-nav-btn:hover {
        background-color: rgba(0, 0, 0, 0.78);
        color: #ffffff;
        transform: translateY(-50%) scale(1.1);
    }
    .yourwish-nav-prev { left: 24px; }
    .yourwish-nav-next { right: 24px; }
    .yourwish-dots-wrapper {
        position: absolute;
        bottom: 22px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .yourwish-dot-pill {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: rgba(148, 163, 184, 0.7);
        box-shadow: 0 1px 3px rgba(0,0,0,0.25);
        border: none;
        cursor: pointer;
        padding: 0;
        transition: all 0.3s ease;
    }
    .yourwish-dot-pill.active {
        background-color: #111827;
        width: 28px;
        border-radius: 4px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.3);
    }

    /* Bank Offer & Coupon Strip */
    .yourwish-bank-offer-strip {
        background: linear-gradient(90deg, #fffbeb 0%, #fef3c7 100%);
        border-top: 1px solid #fef3c7;
        border-bottom: 1px solid #fde68a;
        padding: 14px 0;
        font-size: 0.88rem;
    }
    .yourwish-offer-tag {
        background-color: #92400e;
        color: #ffffff;
        font-weight: 800;
        font-size: 0.72rem;
        padding: 5px 12px;
        border-radius: 4px;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }
    .yourwish-offer-text {
        color: #78350f;
        font-weight: 500;
    }
    .yourwish-coupon-btn {
        background-color: #ffffff;
        border: 1px dashed #d97706;
        color: #b45309;
        font-weight: 700;
        font-size: 0.82rem;
        letter-spacing: 0.05em;
        padding: 5px 12px;
        border-radius: 4px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
    }
    .yourwish-coupon-btn:hover {
        background-color: #fef3c7;
        border-color: #b45309;
    }

    @media (max-width: 767.98px) {
        .yourwish-slide-item { min-height: 440px; }
        .yourwish-nav-btn { width: 38px; height: 38px; font-size: 0.85rem; }
        .yourwish-nav-prev { left: 10px; }
        .yourwish-nav-next { right: 10px; }
        .yourwish-slide-content { padding-top: 40px; padding-bottom: 60px; }
    }
</style>

<div class="yourwish-slider-container" id="yourwishHeroSlider">
    <div class="yourwish-slider-track" id="yourwishSliderTrack">
        @forelse($sliders ?? [] as $idx => $slide)
            @php
                $isDarkText = ($slide->text_color === 'dark');
                $textAlign = $slide->text_position ?? 'left';
                $colClass = match($textAlign) {
                    'center' => 'col-lg-10 mx-auto text-center',
                    'right' => 'col-lg-8 ms-auto text-end',
                    default => 'col-lg-8 text-start',
                };
            @endphp
            <div class="yourwish-slide-item" data-slide-index="{{ $idx }}">
                <!-- Background Image & Gradient Overlay -->
                <div class="yourwish-slide-bg">
                    <picture>
                        @if($slide->mobile_image_url)
                            <source media="(max-width: 767.98px)" srcset="{{ $slide->mobile_image_url }}">
                        @endif
                        <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}">
                    </picture>
                    <div class="{{ $isDarkText ? 'yourwish-slide-overlay-light' : 'yourwish-slide-overlay-dark' }}" style="pointer-events: none;"></div>
                </div>

                <!-- Slide Content Typography -->
                <div class="container yourwish-slide-content">
                    <div class="row align-items-center">
                        <div class="{{ $colClass }}">
                            @if($slide->badge)
                                <div class="mb-3">
                                    <span class="{{ $isDarkText ? 'yourwish-badge-pill-dark' : 'yourwish-badge-pill' }}">
                                        <i class="fa-solid fa-bolt"></i> {{ $slide->badge }}
                                    </span>
                                </div>
                            @endif

                            <h1 class="yourwish-slide-title mb-3 {{ $isDarkText ? 'text-dark' : 'text-white' }}" style="{{ $isDarkText ? 'color: #111827 !important; text-shadow: none;' : '' }}">
                                {!! nl2br(e($slide->title)) !!}
                            </h1>

                            @if($slide->subtitle)
                                <p class="yourwish-slide-subtitle mb-3 {{ $isDarkText ? 'text-dark' : 'text-light' }}" style="{{ $isDarkText ? 'color: #1f2937 !important; text-shadow: none;' : '' }}">
                                    {{ $slide->subtitle }}
                                </p>
                            @endif

                            @if($slide->description)
                                <p class="mb-4 {{ $isDarkText ? 'yourwish-slide-desc-dark' : 'text-white-50' }}" style="max-width: 540px; line-height: 1.6; {{ $textAlign === 'center' ? 'margin-left: auto; margin-right: auto;' : ($textAlign === 'right' ? 'margin-left: auto;' : '') }}">
                                    {{ $slide->description }}
                                </p>
                            @endif

                            <div class="d-flex flex-wrap gap-3 mt-4 {{ $textAlign === 'center' ? 'justify-content-center' : ($textAlign === 'right' ? 'justify-content-end' : '') }}">
                                @if($slide->btn_text)
                                    <a href="{{ $slide->primary_button_url }}" class="yourwish-btn-primary">
                                        <span>{{ $slide->btn_text }}</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                @endif

                                @if($slide->btn_text_2)
                                    <a href="{{ $slide->secondary_button_url }}" class="{{ $isDarkText ? 'yourwish-btn-secondary-dark' : 'yourwish-btn-secondary-light' }}">
                                        <span>{{ $slide->btn_text_2 }}</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="yourwish-slide-item">
                <div class="container yourwish-slide-content py-5">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-8 text-start">
                            <span class="yourwish-badge-pill mb-3">
                                <i class="fa-solid fa-bolt"></i> FOOTWEAR FEST
                            </span>
                            <h1 class="yourwish-slide-title mb-4">YOURWISH SNEAKERS & FOOTWEAR EDIT</h1>
                            <p class="yourwish-slide-subtitle mb-4">NIKE, ADIDAS, PUMA, SKECHERS | MIN. 40% OFF</p>
                            <div class="d-flex flex-wrap gap-3 mt-4">
                                <a href="{{ route('shop.index') }}" class="yourwish-btn-primary">
                                    <span>SHOP FOOTWEAR</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if(isset($sliders) && $sliders->count() > 1)
        <!-- Previous / Next Navigation Arrows -->
        <button class="yourwish-nav-btn yourwish-nav-prev" id="yourwishPrevBtn" onclick="window.yourwishPrev && window.yourwishPrev()" type="button" aria-label="Previous Slide">
            <i class="fa-solid fa-chevron-left"></i>
        </button>
        <button class="yourwish-nav-btn yourwish-nav-next" id="yourwishNextBtn" onclick="window.yourwishNext && window.yourwishNext()" type="button" aria-label="Next Slide">
            <i class="fa-solid fa-chevron-right"></i>
        </button>

        <!-- Indicators -->
        <div class="yourwish-dots-wrapper" id="yourwishDotsWrapper">
            @foreach($sliders as $idx => $slide)
                <button type="button" class="yourwish-dot-pill {{ $idx === 0 ? 'active' : '' }}" onclick="window.yourwishGoTo && window.yourwishGoTo({{ $idx }})" data-slide-index="{{ $idx }}" aria-label="Go to Slide {{ $idx + 1 }}"></button>
            @endforeach
        </div>
    @endif
</div>


<script>
    function copyCouponCode(code, btn) {
        try {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(code).catch(() => fallbackCopy(code));
            } else {
                fallbackCopy(code);
            }
        } catch (e) {
            fallbackCopy(code);
        }

        function fallbackCopy(val) {
            const temp = document.createElement('input');
            temp.value = val;
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
        }

        const icon = btn.querySelector('#couponCopyIcon');
        const display = btn.querySelector('#couponCodeDisplay');
        if (display) {
            const originalText = display.innerText;
            display.innerText = 'COPIED!';
            if (icon) icon.className = 'fa-solid fa-check ms-1 text-success';
            setTimeout(() => {
                display.innerText = originalText;
                if (icon) icon.className = 'fa-regular fa-copy ms-1 text-muted';
            }, 2000);
        }
    }

    (function () {
        let currentIndex = 0;
        let timer = null;
        const slideInterval = 5000;

        function getElements() {
            const slider = document.getElementById('yourwishHeroSlider');
            const track = document.getElementById('yourwishSliderTrack');
            const slides = track ? track.querySelectorAll('.yourwish-slide-item') : [];
            const dots = document.querySelectorAll('.yourwish-dot-pill');
            return { slider, track, slides, dots, total: slides.length };
        }

        function updateSlide(index) {
            const { track, dots, total } = getElements();
            if (!track || total <= 1) return;

            if (index < 0) index = total - 1;
            if (index >= total) index = 0;
            currentIndex = index;

            // Shift exactly 100% per slide index (0%, -100%, -200%, ...)
            track.style.transform = 'translateX(-' + (currentIndex * 100) + '%)';

            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === currentIndex);
            });
        }

        function startAutoplay() {
            stopAutoplay();
            timer = setInterval(() => {
                updateSlide(currentIndex + 1);
            }, slideInterval);
        }

        function stopAutoplay() {
            if (timer) clearInterval(timer);
        }

        // Global functions for buttons
        window.yourwishNext = function() {
            updateSlide(currentIndex + 1);
            startAutoplay();
        };

        window.yourwishPrev = function() {
            updateSlide(currentIndex - 1);
            startAutoplay();
        };

        window.yourwishGoTo = function(idx) {
            updateSlide(idx);
            startAutoplay();
        };

        function initSlider() {
            const { slider, total } = getElements();
            if (!slider || total <= 1) return;

            slider.addEventListener('mouseenter', stopAutoplay);
            slider.addEventListener('mouseleave', startAutoplay);

            // Touch Swipe Handling
            let startX = 0;
            let currentX = 0;

            slider.addEventListener('touchstart', function(e) {
                stopAutoplay();
                startX = e.touches[0].clientX;
                currentX = startX;
            }, { passive: true });

            slider.addEventListener('touchmove', function(e) {
                currentX = e.touches[0].clientX;
            }, { passive: true });

            slider.addEventListener('touchend', function() {
                const diff = startX - currentX;
                if (Math.abs(diff) > 40) {
                    if (diff > 0) window.yourwishNext();
                    else window.yourwishPrev();
                }
                startAutoplay();
            });

            updateSlide(0);
            startAutoplay();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initSlider);
        } else {
            initSlider();
        }
    })();
</script>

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
                        @if($cat->image_url)
                            <img src="{{ $cat->image_url }}" class="img-primary" alt="{{ $cat->name }}">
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

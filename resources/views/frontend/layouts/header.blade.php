<header class="ajio-header">
    <div class="container py-3">
        <div class="row align-items-center g-3">
            <!-- Brand Logo -->
            <div class="col-6 col-md-3 col-lg-2 d-flex align-items-center gap-2">
                @if($siteFavicon = \App\Models\SiteSetting::get('site_favicon'))
                    <img src="{{ asset('storage/' . $siteFavicon) }}" style="width: 36px; height: 36px; object-fit: contain;">
                @endif
                <a href="{{ route('home') }}" class="brand-logo-text">
                    {{ \App\Models\SiteSetting::get('site_name', 'ecommerce') }}
                </a>
            </div>

            <!-- Global Search Input Bar -->
            <div class="col-12 col-md-5 col-lg-6 order-3 order-md-2">
                <form action="{{ route('shop.index') }}" method="GET">
                    <div class="input-group search-input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search for Clothing, Footwear, Electronics, Brands..." value="{{ request('search') }}">
                        <button type="submit" class="btn"><i class="fa fa-magnifying-glass"></i></button>
                    </div>
                </form>
            </div>

            <!-- Header Action Icons (Wishlist, Cart, Account) -->
            <div class="col-6 col-md-4 col-lg-4 order-2 order-md-3 d-flex justify-content-end align-items-center gap-4">
                <!-- Wishlist Icon -->
                <a href="{{ route('wishlist.index') }}" class="text-dark text-decoration-none position-relative d-flex align-items-center gap-1">
                    <i class="fa-regular fa-heart fs-4 text-secondary"></i>
                    <span class="d-none d-lg-inline small font-weight-bold">Wishlist</span>
                    @auth
                        @php $wishlistCount = \App\Models\Wishlist::where('user_id', auth()->id())->count(); @endphp
                        @if($wishlistCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                {{ $wishlistCount }}
                            </span>
                        @endif
                    @endauth
                </a>

                <!-- Cart Drawer Bag Icon -->
                <a href="{{ route('cart.index') }}" class="text-dark text-decoration-none position-relative d-flex align-items-center gap-1">
                    <i class="fa-solid fa-bag-shopping fs-4 text-primary"></i>
                    <span class="d-none d-lg-inline small font-weight-bold">Bag</span>
                    @php $cartCount = \App\Services\CartService::getCartCount(); @endphp
                    @if($cartCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary" style="font-size: 0.65rem;">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                <!-- Account Management Dropdown / Login Link -->
                <div class="dropdown">
                    @auth
                        <a href="#" class="text-dark text-decoration-none d-flex align-items-center gap-2 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            @if(Auth::user()->avatar)
                                <img src="{{ Auth::user()->avatar }}" class="rounded-circle border" style="width: 38px; height: 38px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded-circle p-2 border d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                    <i class="fa-regular fa-user text-secondary"></i>
                                </div>
                            @endif
                            <div class="d-none d-lg-block text-start leading-none">
                                <span class="d-block small font-weight-bold">{{ Auth::user()->name }}</span>
                                <small class="text-muted" style="font-size: 0.7rem;">My Account</small>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                            <li class="dropdown-header font-weight-bold text-dark border-bottom pb-2 mb-1">
                                <i class="fa fa-user-circle me-1 text-primary"></i> {{ Auth::user()->name }}
                            </li>
                            @if(Auth::user()->hasAnyRole(['Admin', 'Manager', 'Staff']))
                                <li><a class="dropdown-item py-2" href="{{ route('dashboard') }}"><i class="fa fa-gauge-high me-2 text-primary"></i> Admin Panel</a></li>
                            @endif
                            <li><a class="dropdown-item py-2" href="{{ route('customer.orders') }}"><i class="fa fa-box me-2 text-primary"></i> My Orders</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('wishlist.index') }}"><i class="fa fa-heart me-2 text-danger"></i> My Wishlist</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('customer.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger"><i class="fa fa-right-from-bracket me-2"></i> Logout</button>
                                </form>
                            </li>
                        </ul>
                    @else
                        <a href="{{ route('login') }}" class="text-dark text-decoration-none d-flex align-items-center gap-2">
                            <div class="bg-light rounded-circle p-2 border d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                <i class="fa-regular fa-user text-secondary"></i>
                            </div>
                            <div class="d-none d-lg-block text-start leading-none">
                                <span class="d-block small font-weight-bold">Sign In</span>
                                <small class="text-muted" style="font-size: 0.7rem;">Login / Register</small>
                            </div>
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Megamenu Category Filter Navigation -->
        <nav class="mt-3 pt-2 border-top d-flex gap-4 overflow-x-auto text-nowrap pb-1">
            <a href="{{ route('shop.index') }}" class="text-dark font-weight-bold text-decoration-none me-2">ALL PRODUCTS</a>
            @foreach(\App\Models\Category::where('status', true)->take(7)->get() as $cat)
                <a href="{{ route('shop.index', ['category' => $cat->id]) }}" class="text-secondary font-weight-bold text-decoration-none text-uppercase hover-primary small me-2">
                    {{ $cat->name }}
                </a>
            @endforeach
            <a href="{{ route('shop.index', ['on_sale' => 1]) }}" class="text-danger font-weight-bold text-decoration-none small"><i class="fa fa-fire me-1"></i> SALE - UP TO 70% OFF</a>
        </nav>
    </div>
</header>

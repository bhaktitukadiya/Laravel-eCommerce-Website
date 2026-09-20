<header class="th-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <!-- Left: Off-canvas Menu Trigger + Quick Collection Links -->
            <div class="d-flex align-items-center gap-4">
                <button class="th-menu-trigger" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuDrawer" aria-controls="menuDrawer" title="Open Navigation Menu">
                    <div class="th-hamburger-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <span>Menu</span>
                </button>

                <nav class="d-none d-lg-flex align-items-center gap-1 border-start ps-3 ms-1">
                    <a href="{{ route('shop.index') }}" class="th-header-nav-link">Shop</a>
                    <a href="{{ route('shop.index', ['sort' => 'latest']) }}" class="th-header-nav-link">New In</a>
                    <a href="{{ route('shop.index', ['on_sale' => 1]) }}" class="th-header-nav-link text-danger fw-bold">Sale</a>
                </nav>
            </div>

            <!-- Center: The Hanger Brand Logo Wordmark -->
            <div class="text-center">
                <a href="{{ url('/') }}" class="brand-logo-text">
                    {{ \App\Models\SiteSetting::get('site_name', 'The Hanger') }}
                </a>
            </div>

            <!-- Right: Utility Action Icons (Search, Account, Wishlist, Bag) -->
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <!-- 1. Search Button Overlay Trigger -->
                <a href="javascript:void(0)" class="th-header-icon" onclick="toggleSearchDrawer(true)" title="Search Store">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </a>

                <!-- 2. Wishlist Icon with Live Count -->
                <a href="{{ route('wishlist.index') }}" class="th-header-icon" title="Saved Wishlist">
                    <i class="fa-regular fa-heart"></i>
                    @auth
                        @php $wishlistCount = \App\Models\Wishlist::where('user_id', auth()->id())->count(); @endphp
                        <span class="th-badge-count wishlist-count-badge {{ $wishlistCount > 0 ? '' : 'd-none' }}">{{ $wishlistCount }}</span>
                    @else
                        <span class="th-badge-count wishlist-count-badge d-none">0</span>
                    @endauth
                </a>

                <!-- 3. Shopping Bag / Cart Drawer Trigger -->
                <a href="javascript:void(0)" class="th-header-icon" data-bs-toggle="offcanvas" data-bs-target="#cartDrawer" aria-controls="cartDrawer" title="Shopping Bag">
                    <i class="fa-solid fa-bag-shopping"></i>
                    @php $cartCount = \App\Services\CartService::getCartCount(); @endphp
                    @if($cartCount > 0)
                        <span class="th-badge-count">{{ $cartCount }}</span>
                    @endif
                </a>

                <!-- 4. Customer Account Dropdown (Last) -->
                <div class="dropdown">
                    @auth
                        <a href="#" class="th-header-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="My Account">
                            <i class="fa-regular fa-user"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border rounded-0 mt-2 p-2" style="font-size: 0.85rem; min-width: 200px;">
                            <li class="dropdown-header font-weight-bold text-dark border-bottom pb-2 mb-1">
                                <i class="fa fa-circle-user me-1 text-muted"></i> {{ Auth::user()->name }}
                            </li>
                            @if(Auth::user()->hasAnyRole(['Admin', 'Manager', 'Staff']))
                                <li><a class="dropdown-item py-2" href="{{ route('dashboard') }}"><i class="fa fa-gauge-high me-2 text-dark"></i> Admin Panel</a></li>
                            @endif
                            <li><a class="dropdown-item py-2" href="{{ route('customer.dashboard') }}"><i class="fa fa-id-card me-2 text-dark"></i> Dashboard</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('customer.orders') }}"><i class="fa fa-box me-2 text-dark"></i> My Orders</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('wishlist.index') }}"><i class="fa fa-heart me-2 text-dark"></i> My Wishlist</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('customer.messages.index') }}"><i class="fa fa-comments me-2 text-dark"></i> Support Inquiries</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('customer.addresses.index') }}"><i class="fa fa-location-dot me-2 text-dark"></i> Saved Addresses</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('customer.profile') }}"><i class="fa fa-user-gear me-2 text-dark"></i> Profile & Password</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('customer.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger fw-bold"><i class="fa fa-right-from-bracket me-2"></i> Sign Out</button>
                                </form>
                            </li>
                        </ul>
                    @else
                        <a href="{{ route('login') }}" class="th-header-icon" title="Sign In / Register">
                            <i class="fa-regular fa-user"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</header>

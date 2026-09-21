<div class="sidebar sidebar-dark sidebar-fixed" id="sidebar">
    <!-- Sidebar Brand -->
    <div class="sidebar-brand d-none d-md-flex align-items-center justify-content-center px-3 text-white text-decoration-none">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-primary text-white rounded-3 p-1 d-flex align-items-center justify-content-center overflow-hidden" style="width: 38px; height: 38px;">
                @if($sidebarFavicon = \App\Models\SiteSetting::get('site_favicon'))
                    <img src="{{ asset('storage/' . $sidebarFavicon) }}" style="width: 100%; height: 100%; object-fit: contain;">
                @else
                    <img src="{{ asset('favicon.svg') }}" style="width: 100%; height: 100%; object-fit: contain;">
                @endif
            </div>
            <div>
                <span class="fw-bold text-white fs-5 d-block leading-none text-uppercase">{{ \App\Models\SiteSetting::get('site_name', 'ecommerce') }}</span>
                <small class="text-muted text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">Store Admin</small>
            </div>
        </div>
    </div>

    <!-- Sidebar Navigation -->
    <ul class="sidebar-nav custom-scroll py-2" data-coreui="navigation" data-simplebar="">
        
        <li class="nav-title">MAIN</li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="fa fa-gauge-high nav-icon"></i> Dashboard
            </a>
        </li>

        <li class="nav-title">CATALOG</li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                <i class="fa fa-layer-group nav-icon"></i> Categories
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.sub-categories.*') ? 'active' : '' }}" href="{{ route('admin.sub-categories.index') }}">
                <i class="fa fa-folder-tree nav-icon"></i> Sub Categories
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}" href="{{ route('admin.brands.index') }}">
                <i class="fa fa-tags nav-icon"></i> Brands
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                <i class="fa fa-box-open nav-icon"></i> Products
                <span class="badge bg-primary ms-auto">1K</span>
            </a>
        </li>

        <li class="nav-title">SALES & PROMOTIONS</li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}" href="{{ route('admin.sliders.index') }}">
                <i class="fa-solid fa-images nav-icon"></i> Hero Sliders
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}" href="{{ route('admin.coupons.index') }}">
                <i class="fa fa-ticket nav-icon"></i> Coupons
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                <i class="fa fa-cart-shopping nav-icon"></i> Orders
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
                <i class="fa fa-users nav-icon"></i> Customers
            </a>
        </li>

        <li class="nav-title">USER MANAGEMENT</li>
        @can('role.view')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}" href="{{ route('admin.roles.index') }}">
                    <i class="fa fa-shield-halved nav-icon"></i> Roles
                </a>
            </li>
        @endcan

        @can('permission.view')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('permissions.*') ? 'active' : '' }}" href="{{ route('permissions.index') }}">
                    <i class="fa fa-key nav-icon"></i> Permissions
                </a>
            </li>
        @endcan

        @can('user.view')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="fa fa-user-gear nav-icon"></i> System Users
                </a>
            </li>
        @endcan

        <li class="nav-title">ENGAGEMENT & SUPPORT</li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}" href="{{ route('admin.contact-messages.index') }}">
                <i class="fa fa-envelope-open-text nav-icon"></i> Inquiries & Chat
                @php
                    $unreadInquiries = 0;
                    try {
                        if (\Illuminate\Support\Facades\Schema::hasTable('contact_messages')) {
                            $unreadInquiries = \App\Models\ContactMessage::where('is_read', false)->count();
                        }
                    } catch (\Throwable $e) {
                        $unreadInquiries = 0;
                    }
                @endphp
                @if($unreadInquiries > 0)
                    <span class="badge bg-danger ms-auto">{{ $unreadInquiries }}</span>
                @endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">
                <i class="fa fa-star nav-icon"></i> Reviews
            </a>
        </li>
        @can('subscriber.view')
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.subscribers.*') ? 'active' : '' }}" href="{{ route('admin.subscribers.index') }}">
                    <i class="fa fa-paper-plane nav-icon"></i> Subscribers
                </a>
            </li>
        @endcan
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.settings.payment.*') ? 'active' : '' }}" href="{{ route('admin.settings.payment.index') }}">
                <i class="fa fa-qrcode nav-icon"></i> Payment Settings
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.settings.general.*') ? 'active' : '' }}" href="{{ route('admin.settings.general.index') }}">
                <i class="fa fa-sliders nav-icon"></i> General Settings
            </a>
        </li>

        <li class="nav-item mt-4 px-3">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 py-2 d-flex align-items-center justify-content-center gap-2">
                    <i class="fa fa-right-from-bracket"></i> Sign Out
                </button>
            </form>
        </li>
    </ul>
</div>

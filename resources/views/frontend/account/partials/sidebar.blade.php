<!-- Customer Account Sidebar Partial -->
<div class="card th-account-card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="card-body text-center p-4 bg-light">
        @if(Auth::user()->avatar_url)
            <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="rounded-circle border mb-3 shadow-xs" style="width: 72px; height: 72px; object-fit: cover;" onerror="this.style.display='none'; document.getElementById('sidebarFallbackAvatar').classList.remove('d-none');">
            <div id="sidebarFallbackAvatar" class="th-account-avatar d-none mb-3">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
        @else
            <div class="th-account-avatar mb-3">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
        @endif
        <h5 class="fw-bold text-dark mb-0">{{ Auth::user()->name }}</h5>
        <p class="text-muted small mb-2">{{ Auth::user()->email }}</p>
        <span class="badge bg-dark text-white border">Customer Account</span>
    </div>
    <div class="list-group list-group-flush th-account-nav">
        <a href="{{ route('customer.dashboard') }}" class="list-group-item list-group-item-action py-3 font-weight-bold {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
            <i class="fa fa-gauge-high me-2"></i> Dashboard Overview
        </a>
        <a href="{{ route('customer.orders') }}" class="list-group-item list-group-item-action py-3 font-weight-bold {{ request()->routeIs('customer.orders*') ? 'active' : '' }}">
            <i class="fa fa-box me-2"></i> My Orders & Purchases
        </a>
        <a href="{{ route('wishlist.index') }}" class="list-group-item list-group-item-action py-3 font-weight-bold {{ (request()->routeIs('wishlist.*') || request()->routeIs('customer.wishlist*')) ? 'active' : '' }}">
            <i class="fa fa-heart me-2 {{ (request()->routeIs('wishlist.*') || request()->routeIs('customer.wishlist*')) ? 'text-white' : 'text-danger' }}"></i> My Wishlist
            @php $userWishlistCount = \App\Models\Wishlist::where('user_id', Auth::id())->count(); @endphp
            @if($userWishlistCount > 0)
                <span class="badge {{ (request()->routeIs('wishlist.*') || request()->routeIs('customer.wishlist*')) ? 'bg-white text-dark' : 'bg-secondary' }} float-end ms-auto">{{ $userWishlistCount }}</span>
            @endif
        </a>
        <a href="{{ route('customer.messages.index') }}" class="list-group-item list-group-item-action py-3 font-weight-bold {{ request()->routeIs('customer.messages.*') ? 'active' : '' }}">
            <i class="fa fa-comments me-2"></i> Support Inquiries
            @php
                $userInquiriesCount = 0;
                try {
                    if (\Illuminate\Support\Facades\Schema::hasTable('contact_messages')) {
                        $userInquiriesCount = \App\Models\ContactMessage::where('user_id', Auth::id())->count();
                    }
                } catch (\Throwable $e) { $userInquiriesCount = 0; }
            @endphp
            @if($userInquiriesCount > 0)
                <span class="badge {{ request()->routeIs('customer.messages.*') ? 'bg-white text-dark' : 'bg-secondary' }} float-end ms-auto">{{ $userInquiriesCount }}</span>
            @endif
        </a>
        <a href="{{ route('customer.addresses.index') }}" class="list-group-item list-group-item-action py-3 font-weight-bold {{ request()->routeIs('customer.addresses.*') ? 'active' : '' }}">
            <i class="fa fa-location-dot me-2"></i> Saved Addresses
        </a>
        <a href="{{ route('customer.profile') }}" class="list-group-item list-group-item-action py-3 font-weight-bold {{ request()->routeIs('customer.profile*') ? 'active' : '' }}">
            <i class="fa fa-user-gear me-2"></i> Profile & Password
        </a>
    </div>
</div>

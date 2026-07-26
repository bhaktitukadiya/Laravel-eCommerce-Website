<div class="sidebar position-fixed">

    <h4 class="text-center text-white py-3">E-Commerce</h4>

    <a
        class="{{ request()->routeIs('dashboard') ? 'bg-primary' : '' }}"
        href="{{ route('dashboard') }}"
    >
        Dashboard
    </a>

    <a
        class="{{ request()->routeIs('admin.categories.*') ? 'bg-primary' : '' }}"
        href="{{ route('admin.categories.index') }}"
    >
        <i class="fa fa-list"></i>
        Category
    </a>

    <a
        class="{{ request()->routeIs('admin.sub-categories.*') ? 'bg-primary' : '' }}"
        href="{{ route('admin.sub-categories.index') }}"
    >
        <i class="fa fa-folder"></i>
        Sub Category
    </a>

    <a
        class="{{ request()->routeIs('admin.brands.*') ? 'bg-primary' : '' }}"
        href="{{ route('admin.brands.index') }}"
    >
        <i class="fa fa-tag"></i>
        Brand
    </a>

    <a
        class="{{ request()->routeIs('admin.products.*') ? 'bg-primary' : '' }}"
        href="{{ route('admin.products.index') }}"
    >
        <i class="fa fa-box"></i>
        Products
    </a>

    <a
        class="{{ request()->routeIs('admin.coupons.*') ? 'bg-primary' : '' }}"
        href="{{ route('admin.coupons.index') }}"
    >
        <i class="fa fa-ticket"></i>
        Coupons
    </a>

    <a href="#">
        <i class="fa fa-cart-shopping"></i>
        Orders
    </a>

    <a href="#">
        <i class="fa fa-users"></i>
        Customers
    </a>

    @can('role.view')
        <a href="{{ route('admin.roles.index') }}"
            class="{{
                    request()->routeIs('admin.roles.index') ||
                    request()->routeIs('admin.roles.edit') ||
                    request()->routeIs('admin.roles.show')
                    ? 'bg-primary' : ''
            }}
       >
            Roles
        </a>
    @endcan

    @can('permission.view')
        <a href="{{ route('permissions.index') }}">
            Permissions
        </a>
    @endcan

    @can('user.view')
        <a href="{{ route('users.index') }}">
            Users
        </a>
    @endcan

    <a href="#">
        <i class="fa fa-star"></i>
        Reviews
    </a>

    <a href="#">
        <i class="fa fa-envelope"></i>
        Subscribers
    </a>

    <a href="#">
        <i class="fa fa-cog"></i>
        Settings
    </a>

    <form action="{{ route('logout') }}" method="POST">

        @csrf
        <button class="btn btn-danger w-100 mt-3">Logout</button>

    </form>
</div>

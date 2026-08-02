<header class="header header-sticky p-0 mb-4 border-bottom">
    <div class="container-fluid px-4 py-2 d-flex align-items-center justify-content-between">
        <!-- Sidebar Toggle Button -->
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-light border-0 shadow-none text-muted" type="button" onclick="document.querySelector('#sidebar').classList.toggle('hide');">
                <i class="fa fa-bars fs-5"></i>
            </button>

            <!-- Breadcrumbs -->
            <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Admin</a></li>
                    <li class="breadcrumb-item active fw-medium text-dark" aria-current="page">Dashboard</li>
                </ol>
            </nav>
        </div>

        <!-- Right Header User Menu -->
        <ul class="header-nav ms-auto me-3 d-flex align-items-center gap-3 list-unstyled mb-0">
            <li class="nav-item">
                <a class="nav-link text-muted position-relative p-2" href="#">
                    <i class="fa fa-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                        <span class="visually-hidden">New alerts</span>
                    </span>
                </a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link py-0 d-flex align-items-center gap-2 text-decoration-none dropdown-toggle" href="#" role="button" data-coreui-toggle="dropdown" aria-expanded="false">
                    <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 38px; height: 38px;">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="d-none d-lg-block text-start leading-tight">
                        <span class="fw-bold text-dark d-block small">{{ Auth::user()->name }}</span>
                        <small class="text-muted" style="font-size: 0.7rem;">{{ Auth::user()->roles->first()->name ?? 'Administrator' }}</small>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                    <li class="dropdown-header bg-light fw-bold text-muted small py-2 px-3">ACCOUNT</li>
                    <li><a class="dropdown-item py-2 px-3 small" href="{{ route('admin.profile.index') }}"><i class="fa fa-user me-2 text-muted"></i> Admin Profile</a></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 px-3 small text-danger"><i class="fa fa-right-from-bracket me-2"></i> Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</header>

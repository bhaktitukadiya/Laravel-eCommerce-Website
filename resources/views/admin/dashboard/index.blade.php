@extends('admin.layouts.master')

@section('title', 'Admin Dashboard - CoreUI Store')

@section('content')
<!-- Welcome Banner -->
<div class="card bg-primary text-white border-0 mb-4 shadow-sm" style="background: linear-gradient(135deg, #321fdb 0%, #1f1498 100%);">
    <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1"><i class="fa fa-wave-square me-2"></i>Welcome back, {{ Auth::user()->name }}!</h4>
            <p class="mb-0 text-white-50">Here is your e-commerce store overview, performance metrics, and inventory activities.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.create') }}" class="btn btn-light text-primary fw-semibold btn-sm px-3">
                <i class="fa fa-plus me-1"></i> Add Product
            </a>
            <a href="{{ route('admin.coupons.create') }}" class="btn btn-outline-light btn-sm px-3">
                <i class="fa fa-ticket me-1"></i> Create Coupon
            </a>
        </div>
    </div>
</div>

<!-- 4 Key Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small font-weight-bold text-uppercase">Total Products</span>
                    <h3 class="fw-bold my-1 text-dark">{{ number_format($totalProducts) }}</h3>
                    <small class="text-success fw-semibold"><i class="fa fa-arrow-up me-1"></i>1,000 Seeded Items</small>
                </div>
                <div class="bg-primary-subtle text-primary rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="fa fa-box-open fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small font-weight-bold text-uppercase">Categories</span>
                    <h3 class="fw-bold my-1 text-dark">{{ $totalCategories }} <span class="fs-6 text-muted font-normal">/ {{ $totalSubCategories }} Subs</span></h3>
                    <small class="text-info fw-semibold"><i class="fa fa-layer-group me-1"></i>Organized Catalog</small>
                </div>
                <div class="bg-info-subtle text-info rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="fa fa-folder-tree fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small font-weight-bold text-uppercase">Active Brands</span>
                    <h3 class="fw-bold my-1 text-dark">{{ $totalBrands }}</h3>
                    <small class="text-warning fw-semibold"><i class="fa fa-tags me-1"></i>Apple, Samsung, Nike...</small>
                </div>
                <div class="bg-warning-subtle text-warning rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="fa fa-tag fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small font-weight-bold text-uppercase">Customers</span>
                    <h3 class="fw-bold my-1 text-dark">{{ number_format($totalCustomers) }}</h3>
                    <small class="text-success fw-semibold"><i class="fa fa-users me-1"></i>Registered Accounts</small>
                </div>
                <div class="bg-success-subtle text-success rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="fa fa-users fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <!-- Revenue & Sales Performance Chart -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold text-dark"><i class="fa fa-chart-line me-2 text-primary"></i>Sales & Revenue Trend</h6>
                <span class="badge bg-light text-dark border">Year 2026</span>
            </div>
            <div class="card-body p-3">
                <canvas id="revenueChart" style="max-height: 280px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Category Distribution Doughnut Chart -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark"><i class="fa fa-chart-pie me-2 text-primary"></i>Product Categories Share</h6>
            </div>
            <div class="card-body p-3 d-flex align-items-center justify-content-center">
                <canvas id="categoryChart" style="max-height: 250px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Tables & Coupons Row -->
<div class="row g-3">
    <!-- Recently Added Products Table -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold text-dark"><i class="fa fa-boxes-stacked me-2 text-primary"></i>Recently Added Products</h6>
                <a href="{{ route('admin.products.index') }}" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold">View All Products &rarr;</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Brand</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentProducts as $prd)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ \Illuminate\Support\Str::startsWith($prd->image, ['http://', 'https://']) ? $prd->image : asset('storage/' . $prd->image) }}" alt="{{ $prd->name }}" class="rounded border p-1 bg-white" style="width: 42px; height: 42px; object-fit: cover;">
                                            <div>
                                                <div class="fw-bold text-dark small text-truncate" style="max-width: 180px;">{{ $prd->name }}</div>
                                                <small class="text-muted font-monospace" style="font-size: 0.72rem;">{{ $prd->sku }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-light text-dark border">{{ $prd->category->name ?? 'N/A' }}</span></td>
                                    <td><span class="badge bg-secondary-subtle text-secondary">{{ $prd->brand->name ?? 'N/A' }}</span></td>
                                    <td class="fw-bold text-dark">{{ format_currency($prd->price) }}</td>
                                    <td>
                                        @if($prd->quantity > 20)
                                            <span class="badge bg-success-subtle text-success">{{ $prd->quantity }} in stock</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning">{{ $prd->quantity }} low stock</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($prd->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No products available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Coupons Widget -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h6 class="mb-0 fw-bold text-dark"><i class="fa fa-ticket me-2 text-primary"></i>Active Store Coupons</h6>
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold">Manage &rarr;</a>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-column gap-3">
                    @forelse($coupons as $cpn)
                        <div class="p-3 rounded border bg-light d-flex align-items-center justify-content-between">
                            <div>
                                <span class="badge bg-dark font-monospace fs-6 px-2 py-1 mb-1 d-inline-block">{{ $cpn->code }}</span>
                                <div class="small fw-semibold text-success">
                                    @if($cpn->discount_type === 'percent')
                                        {{ (float)$cpn->discount_value }}% OFF (Min {{ format_currency($cpn->min_purchase) }})
                                    @else
                                        {{ format_currency($cpn->discount_value) }} OFF (Min {{ format_currency($cpn->min_purchase) }})
                                    @endif
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-primary-subtle text-primary">{{ $cpn->used_count }} Uses</span>
                                <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                                    {{ $cpn->end_date ? $cpn->end_date->format('M d, Y') : 'No Expiry' }}
                                </small>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small">No coupons created yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Revenue & Sales Chart
    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
    const gradient = ctxRevenue.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(50, 31, 219, 0.3)');
    gradient.addColorStop(1, 'rgba(50, 31, 219, 0.0)');

    new Chart(ctxRevenue, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Monthly Revenue ($)',
                data: [12500, 15400, 18200, 21000, 19800, 24500, 28900, 31200, 29800, 35000, 42000, 48500],
                borderColor: '#321fdb',
                borderWidth: 3,
                backgroundColor: gradient,
                fill: true,
                tension: 0.35,
                pointBackgroundColor: '#321fdb',
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f0f2f5' },
                    ticks: {
                        callback: function(value) { return '$' + value.toLocaleString(); }
                    }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    // 2. Category Share Doughnut Chart
    const ctxCategory = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctxCategory, {
        type: 'doughnut',
        data: {
            labels: ['Electronics', 'Fashion', 'Home & Kitchen', 'Sports', 'Beauty'],
            datasets: [{
                data: [35, 25, 18, 12, 10],
                backgroundColor: ['#321fdb', '#3399ff', '#f9b115', '#2eb85c', '#e55353'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12, padding: 12 }
                }
            },
            cutout: '70%'
        }
    });
});
</script>
@endpush

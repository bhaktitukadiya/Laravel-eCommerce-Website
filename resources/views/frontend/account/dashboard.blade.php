@extends('frontend.layouts.master')

@section('title', 'Customer Dashboard - ' . \App\Models\SiteSetting::get('site_name', 'ecommerce'))

@section('content')
<div class="container py-5">
    @include('frontend.layouts.breadcrumbs', [
        'items' => [
            'My Account' => null,
            'Dashboard' => null,
        ]
    ])
    <div class="row g-4">
        <!-- Customer Account Sidebar -->
        <div class="col-md-3">
            @include('frontend.account.partials.sidebar')
        </div>

        <!-- Dashboard Main Content -->
        <div class="col-md-9">
            <!-- Welcome Header -->
            <div class="card th-account-card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="th-serif fw-bold text-dark mb-1">Welcome back, {{ Auth::user()->name }}!</h4>
                            <p class="text-muted small mb-0">Overview of your account activity, recent orders, and wishlist.</p>
                        </div>
                        <a href="{{ route('shop.index') }}" class="btn btn-dark btn-sm px-3">
                            <i class="fa fa-bag-shopping me-1"></i> Browse Store
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats Metric Row -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card th-account-card border-0 shadow-sm rounded-3 p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.05em;">Total Orders</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1">{{ $totalOrdersCount }}</h3>
                            </div>
                            <div class="bg-light text-dark p-3 rounded-circle border">
                                <i class="fa fa-box fs-5"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card th-account-card border-0 shadow-sm rounded-3 p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.05em;">Total Spent</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1">{{ format_currency($totalSpent) }}</h3>
                            </div>
                            <div class="bg-light text-dark p-3 rounded-circle border">
                                <i class="fa fa-wallet fs-5"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card th-account-card border-0 shadow-sm rounded-3 p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.05em;">Saved Wishlist</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1">{{ \App\Models\Wishlist::where('user_id', Auth::id())->count() }}</h3>
                            </div>
                            <div class="bg-light text-danger p-3 rounded-circle border">
                                <i class="fa-solid fa-heart fs-5"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Orders Table -->
            <div class="card th-account-card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="fa fa-clock-rotate-left me-2 text-dark"></i> Recent Purchases
                    </h6>
                    <a href="{{ route('customer.orders') }}" class="btn btn-sm btn-outline-dark">View All Orders</a>
                </div>
                <div class="card-body p-0">
                    @if($recentOrders->isEmpty())
                        <div class="text-center py-5">
                            <i class="fa fa-box-open fs-1 text-muted mb-2"></i>
                            <p class="text-muted small mb-0">No recent purchases found.</p>
                            <a href="{{ route('shop.index') }}" class="btn btn-dark btn-sm mt-3 px-3">Start Shopping</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table align-middle mb-0 table-hover">
                                <thead class="table-light small text-uppercase" style="letter-spacing: 0.05em;">
                                    <tr>
                                        <th>Order #</th>
                                        <th>Date</th>
                                        <th>Total</th>
                                        <th>Payment</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentOrders as $order)
                                        <tr>
                                            <td class="fw-bold text-dark">{{ $order->order_number }}</td>
                                            <td class="text-secondary small">{{ $order->created_at->format('M d, Y') }}</td>
                                            <td class="fw-bold text-dark">{{ format_currency($order->grand_total) }}</td>
                                            <td>
                                                <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success-subtle text-success border border-success' : 'bg-warning-subtle text-warning border border-warning' }}">
                                                    {{ ucfirst($order->payment_status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge {{ $order->order_status === 'delivered' ? 'bg-success' : 'bg-dark' }}">
                                                    {{ ucfirst($order->order_status) }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('customer.orders') }}" class="btn btn-sm btn-outline-dark">Details</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

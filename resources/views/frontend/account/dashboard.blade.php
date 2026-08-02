@extends('frontend.layouts.master')

@section('title', 'Customer Dashboard - ' . \App\Models\SiteSetting::get('site_name', 'ecommerce'))

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <!-- Customer Account Sidebar -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                <div class="card-body text-center p-4 bg-light">
                    @if(Auth::user()->avatar)
                        <img src="{{ Auth::user()->avatar }}" class="rounded-circle border mb-3" style="width: 70px; height: 70px; object-fit: cover;">
                    @else
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 font-weight-bold fs-3" style="width: 70px; height: 70px;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <h5 class="fw-bold text-dark mb-0">{{ Auth::user()->name }}</h5>
                    <p class="text-muted small mb-2">{{ Auth::user()->email }}</p>
                    <span class="badge bg-primary-subtle text-primary border">Customer Account</span>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('customer.dashboard') }}" class="list-group-item list-group-item-action py-3 font-weight-bold active border-0">
                        <i class="fa fa-gauge-high me-2 text-primary"></i> Dashboard Overview
                    </a>
                    <a href="{{ route('customer.orders') }}" class="list-group-item list-group-item-action py-3 font-weight-bold border-0">
                        <i class="fa fa-box me-2 text-secondary"></i> My Orders & Purchases
                    </a>
                    <a href="{{ route('wishlist.index') }}" class="list-group-item list-group-item-action py-3 font-weight-bold border-0">
                        <i class="fa fa-heart me-2 text-danger"></i> My Wishlist
                    </a>
                </div>
            </div>
        </div>

        <!-- Dashboard Main Content -->
        <div class="col-md-9">
            <!-- Welcome Header -->
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                    <h4 class="fw-extrabold text-dark mb-1">Welcome back, {{ Auth::user()->name }}!</h4>
                    <p class="text-muted mb-0">Manage your orders, view purchase receipts, and manage your wishlist items.</p>
                </div>
            </div>

            <!-- Stats Metric Row -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-3 p-3 border-start border-4 border-primary">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Total Orders</small>
                                <h3 class="fw-bold text-dark mb-0">{{ $totalOrdersCount }}</h3>
                            </div>
                            <div class="bg-primary-subtle text-primary p-3 rounded-circle">
                                <i class="fa fa-box fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-3 p-3 border-start border-4 border-success">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Total Spent</small>
                                <h3 class="fw-bold text-success mb-0">{{ format_currency($totalSpent) }}</h3>
                            </div>
                            <div class="bg-success-subtle text-success p-3 rounded-circle">
                                <i class="fa fa-wallet fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-3 p-3 border-start border-4 border-danger">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.75rem;">Saved Wishlist</small>
                                <h3 class="fw-bold text-danger mb-0">{{ \App\Models\Wishlist::where('user_id', Auth::id())->count() }}</h3>
                            </div>
                            <div class="bg-danger-subtle text-danger p-3 rounded-circle">
                                <i class="fa fa-heart fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Orders Table -->
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-extrabold text-dark mb-0"><i class="fa fa-clock-rotate-left me-2 text-primary"></i> Recent Purchases</h5>
                    <a href="{{ route('customer.orders') }}" class="btn btn-sm btn-outline-primary font-weight-bold">View All Orders</a>
                </div>
                <div class="card-body p-0">
                    @if($recentOrders->isEmpty())
                        <div class="text-center py-5">
                            <i class="fa fa-box-open fs-1 text-muted mb-2"></i>
                            <p class="text-muted mb-0">No recent purchases found.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light small text-uppercase">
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
                                            <td class="fw-bold text-success">{{ format_currency($order->grand_total) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}-subtle text-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }} border">
                                                    {{ ucfirst($order->payment_status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $order->order_status === 'delivered' ? 'success' : 'primary' }}">
                                                    {{ ucfirst($order->order_status) }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('customer.orders') }}" class="btn btn-sm btn-light border font-weight-bold">Details</a>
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

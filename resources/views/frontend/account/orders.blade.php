@extends('frontend.layouts.master')

@section('title', 'My Orders - ' . \App\Models\SiteSetting::get('site_name', 'ecommerce'))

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
                    <a href="{{ route('customer.dashboard') }}" class="list-group-item list-group-item-action py-3 font-weight-bold border-0">
                        <i class="fa fa-gauge-high me-2 text-secondary"></i> Dashboard Overview
                    </a>
                    <a href="{{ route('customer.orders') }}" class="list-group-item list-group-item-action py-3 font-weight-bold active border-0">
                        <i class="fa fa-box me-2 text-primary"></i> My Orders & Purchases
                    </a>
                    <a href="{{ route('wishlist.index') }}" class="list-group-item list-group-item-action py-3 font-weight-bold border-0">
                        <i class="fa fa-heart me-2 text-danger"></i> My Wishlist
                    </a>
                </div>
            </div>
        </div>

        <!-- Orders Main Section -->
        <div class="col-md-9">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-extrabold text-dark mb-0"><i class="fa fa-box me-2 text-primary"></i> My Orders History</h5>
                    <span class="badge bg-secondary">{{ $orders->total() }} Total Orders</span>
                </div>
                <div class="card-body p-4">
                    @if($orders->isEmpty())
                        <div class="text-center py-5">
                            <div class="bg-light rounded-circle p-4 d-inline-block mb-3">
                                <i class="fa fa-box-open fs-1 text-muted"></i>
                            </div>
                            <h5 class="fw-bold text-dark">No orders found</h5>
                            <p class="text-muted small">You haven't placed any orders yet. Start exploring our collections today!</p>
                            <a href="{{ route('shop.index') }}" class="btn btn-primary font-weight-bold px-4 py-2 mt-2">
                                <i class="fa fa-bag-shopping me-2"></i> Start Shopping
                            </a>
                        </div>
                    @else
                        <div class="d-flex flex-column gap-4">
                            @foreach($orders as $order)
                                <div class="card border rounded-3 overflow-hidden shadow-xs">
                                    <!-- Order Header -->
                                    <div class="card-header bg-light d-flex flex-wrap justify-content-between align-items-center py-3 px-4">
                                        <div class="d-flex gap-4 align-items-center">
                                            <div>
                                                <small class="text-muted text-uppercase d-block fw-bold" style="font-size: 0.7rem;">Order Reference</small>
                                                <span class="fw-bold text-dark">{{ $order->order_number }}</span>
                                            </div>
                                            <div>
                                                <small class="text-muted text-uppercase d-block fw-bold" style="font-size: 0.7rem;">Date Placed</small>
                                                <span class="text-secondary small">{{ $order->created_at->format('M d, Y') }}</span>
                                            </div>
                                            <div>
                                                <small class="text-muted text-uppercase d-block fw-bold" style="font-size: 0.7rem;">Total Amount</small>
                                                <span class="fw-bold text-success">{{ format_currency($order->grand_total) }}</span>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-2 align-items-center mt-2 mt-sm-0">
                                            <!-- Payment Status Badge -->
                                            <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}-subtle text-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }} border px-3 py-2">
                                                <i class="fa fa-credit-card me-1"></i> {{ ucfirst($order->payment_status) }} ({{ strtoupper($order->payment_method) }})
                                            </span>
                                            <!-- Order Status Badge -->
                                            <span class="badge bg-{{ $order->order_status === 'delivered' ? 'success' : ($order->order_status === 'cancelled' ? 'danger' : 'primary') }} px-3 py-2">
                                                <i class="fa fa-truck me-1"></i> {{ ucfirst($order->order_status) }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Order Items -->
                                    <div class="card-body p-4">
                                        <div class="d-flex flex-column gap-3">
                                            @foreach($order->items as $item)
                                                <div class="d-flex align-items-center justify-content-between border-bottom pb-3">
                                                    <div class="d-flex align-items-center gap-3">
                                                        @if($item->product && $item->product->primary_image)
                                                            <img src="{{ asset('storage/' . $item->product->primary_image) }}" class="rounded border" style="width: 60px; height: 60px; object-fit: cover;">
                                                        @else
                                                            <div class="bg-light rounded border d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                                <i class="fa fa-image text-muted"></i>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <h6 class="fw-bold text-dark mb-1">{{ $item->product_name }}</h6>
                                                            <small class="text-muted">Qty: {{ $item->quantity }} &times; {{ format_currency($item->price) }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="fw-bold text-dark">{{ format_currency($item->total) }}</span>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Order Footer Shipping Address Summary -->
                                    <div class="card-footer bg-white border-top p-3 px-4 d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="fa fa-location-dot me-1 text-secondary"></i> Delivered to: <strong>{{ $order->shipping_name }}</strong>, {{ $order->shipping_address }}, {{ $order->shipping_city }}
                                        </small>
                                        @if($order->payment_method === 'upi_qr' && $order->payment_status !== 'paid')
                                            <a href="{{ route('payment.upi.show', $order->id) }}" class="btn btn-sm btn-outline-primary font-weight-bold">
                                                Complete UPI Payment
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4">
                            {{ $orders->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

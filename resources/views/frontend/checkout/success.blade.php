@extends('frontend.layouts.master')

@section('title', 'Order Confirmed #' . $order->order_number . ' - ' . \App\Models\SiteSetting::get('site_name', 'The Hanger'))

@section('content')
<div class="container py-5" style="max-width: 680px;">
    @include('frontend.layouts.breadcrumbs', [
        'items' => [
            'Shop' => route('shop.index'),
            'Orders' => route('customer.orders'),
            'Order Confirmed' => null,
        ]
    ])
    <div class="p-4 p-md-5 border bg-white text-center">
        <div class="mb-4">
            <i class="fa-solid fa-circle-check text-dark display-4 mb-3"></i>
            <span class="text-uppercase small fw-bold text-muted d-block" style="letter-spacing: 0.15em;">Thank You</span>
            <h2 class="th-serif display-6 fw-bold text-dark mb-2">Your Order is Confirmed</h2>
            <p class="text-muted small mb-0">We have received your order and are preparing it for shipment.</p>
        </div>

        <div class="p-3 bg-light border text-start mb-4 d-flex justify-content-between align-items-center">
            <div>
                <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem; letter-spacing: 0.05em;">Order Reference</small>
                <span class="fw-bold font-monospace text-dark fs-5">#{{ $order->order_number }}</span>
            </div>
            <div class="text-end">
                <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Paid</small>
                <span class="fw-bold text-dark th-serif fs-4">{{ format_currency($order->grand_total) }}</span>
            </div>
        </div>

        @if($order->payment_method === 'upi_qr' && $order->upi_utr)
            <div class="alert alert-dark text-start rounded-0 mb-4 small">
                <i class="fa-solid fa-qrcode me-2"></i> UPI Payment UTR Reference: <strong>{{ $order->upi_utr }}</strong> (Status: <code>{{ ucfirst($order->payment_status) }}</code>)
            </div>
        @endif

        <div class="text-start border-top pt-3 mb-4">
            <h6 class="th-serif mb-2">Shipping Information</h6>
            <div class="text-muted small">
                <strong class="text-dark">{{ $order->shipping_name }}</strong><br>
                {{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_zip }}<br>
                <i class="fa fa-phone me-1"></i> {{ $order->shipping_phone }}
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
            <a href="{{ route('customer.orders') }}" class="btn-th-outline text-decoration-none">Track My Order</a>
            <a href="{{ route('shop.index') }}" class="btn-th-solid text-decoration-none">Continue Shopping</a>
        </div>
    </div>
</div>
@endsection

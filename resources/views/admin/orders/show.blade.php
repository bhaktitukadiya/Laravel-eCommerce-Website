@extends('admin.layouts.master')

@section('title', 'Order Details - ' . $order->order_number)

@section('content')
<!-- Header Card -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-receipt me-2 text-primary"></i>Order: <span class="font-monospace text-primary">{{ $order->order_number }}</span></h5>
            @if($order->order_status === 'pending')
                <span class="badge bg-warning text-dark fs-6">Pending</span>
            @elseif($order->order_status === 'processing')
                <span class="badge bg-info text-dark fs-6">Processing</span>
            @elseif($order->order_status === 'shipped')
                <span class="badge bg-primary fs-6">Shipped</span>
            @elseif($order->order_status === 'delivered')
                <span class="badge bg-success fs-6">Delivered</span>
            @else
                <span class="badge bg-danger fs-6">Cancelled</span>
            @endif

            @if($order->payment_status === 'paid')
                <span class="badge bg-success fs-6">Paid</span>
            @else
                <span class="badge bg-outline-warning text-dark border fs-6">Payment: {{ ucfirst($order->payment_status) }}</span>
            @endif
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="btn btn-dark btn-sm">
                <i class="fa fa-file-invoice me-1 text-warning"></i> Print GST Invoice
            </a>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa fa-arrow-left me-1"></i> Back to Orders
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="row g-4">
    <!-- Left Column: Order Items Table -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 font-weight-bold text-dark"><i class="fa fa-box me-2 text-primary"></i>Order Items ({{ $order->items->count() }})</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ \Illuminate\Support\Str::startsWith($item->product->image, ['http://', 'https://']) ? $item->product->image : asset('storage/' . $item->product->image) }}" class="rounded border p-1 bg-white" style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded border p-2 text-muted text-center" style="width: 50px; height: 50px;"><i class="fa fa-image mt-2"></i></div>
                                            @endif
                                            <div>
                                                <div class="fw-bold text-dark">{{ $item->product_name }}</div>
                                                @if($item->product)
                                                    <small class="text-muted font-monospace">SKU: {{ $item->product->sku }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">{{ format_currency($item->price) }}</td>
                                    <td class="text-center fw-bold">{{ $item->quantity }}</td>
                                    <td class="text-end fw-bold text-dark">{{ format_currency($item->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-light border-0 p-4">
                <div class="row justify-content-end">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal:</span>
                            <span class="fw-semibold">{{ format_currency($order->subtotal) }}</span>
                        </div>
                        @if($order->discount_amount > 0)
                            <div class="d-flex justify-content-between mb-2 text-success">
                                <span>Discount ({{ $order->coupon_code }}):</span>
                                <span class="fw-semibold">-{{ format_currency($order->discount_amount) }}</span>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Shipping Cost:</span>
                            <span class="fw-semibold">{{ format_currency($order->shipping_cost) }}</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fs-5 font-weight-bold text-dark">
                            <span>Grand Total:</span>
                            <span class="text-success">{{ format_currency($order->grand_total) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Status Update & Customer Info -->
    <div class="col-lg-4">
        <!-- Order & Payment Status Form Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 font-weight-bold text-dark"><i class="fa fa-sliders me-2 text-primary"></i>Update Status</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="order_status" class="form-label font-weight-bold">Order Status</label>
                        <select name="order_status" id="order_status" class="form-select">
                            <option value="pending" {{ $order->order_status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ $order->order_status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ $order->order_status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="payment_status" class="form-label font-weight-bold">Payment Status</label>
                        <select name="payment_status" id="payment_status" class="form-select">
                            <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                            <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fa fa-save me-1"></i> Save Status Updates
                    </button>
                </form>
            </div>
        </div>

        <!-- Customer Shipping Address Card -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 font-weight-bold text-dark"><i class="fa fa-user me-2 text-primary"></i>Customer Shipping Info</h6>
            </div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.7rem;">Customer Name</small>
                    <div class="fw-bold text-dark fs-6">{{ $order->shipping_name }}</div>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.7rem;">Email Address</small>
                    <div class="text-dark">{{ $order->shipping_email }}</div>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.7rem;">Phone Number</small>
                    <div class="text-dark">{{ $order->shipping_phone }}</div>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.7rem;">Shipping Address</small>
                    <div class="text-dark">
                        {{ $order->shipping_address }}<br>
                        {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}<br>
                        <strong>{{ $order->shipping_country }}</strong>
                    </div>
                </div>
                <div class="mb-0">
                    <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.7rem;">Payment Method & Transaction</small>
                    <span class="badge bg-dark font-monospace text-uppercase me-1">{{ $order->payment_method }}</span>
                    @if($order->upi_utr || $order->transaction_id)
                        <div class="mt-2 p-2 bg-primary-subtle text-primary rounded border border-primary-subtle font-monospace small">
                            <i class="fa fa-qrcode me-1"></i> UPI UTR Ref: <strong>{{ $order->upi_utr ?: $order->transaction_id }}</strong>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('admin.layouts.master')

@section('title', 'Order Management')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-cart-shopping me-2 text-primary"></i>Customer Orders</h5>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-body bg-light border-bottom py-3">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="fa fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Order #, Name, Email..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-3">
                <select name="order_status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Order Statuses</option>
                    <option value="pending" {{ request('order_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ request('order_status') === 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ request('order_status') === 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered" {{ request('order_status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ request('order_status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="col-md-2">
                <select name="payment_status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Payment Statuses</option>
                    <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="refunded" {{ request('payment_status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>

            <div class="col-md-2">
                <div class="d-flex align-items-center">
                    <label class="form-label me-1 mb-0 text-nowrap small text-muted">Show:</label>
                    <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
            </div>

            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-secondary w-100"><i class="fa fa-filter me-1"></i> Filter</button>
                @if(request()->hasAny(['search', 'order_status', 'payment_status', 'per_page']))
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters"><i class="fa fa-rotate"></i></a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        @if(session('success'))
            <div class="alert alert-success m-3">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Grand Total</th>
                        <th>Payment</th>
                        <th>Order Status</th>
                        <th>Order Date</th>
                        <th class="text-end" style="width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage() }}</td>
                            <td><span class="badge bg-dark font-monospace fs-6 px-2 py-1">{{ $order->order_number }}</span></td>
                            <td>
                                <div class="fw-bold text-dark">{{ $order->shipping_name }}</div>
                                <small class="text-muted">{{ $order->shipping_email }}</small>
                            </td>
                            <td class="fw-bold text-success">{{ format_currency($order->grand_total) }}</td>
                            <td>
                                @if($order->payment_status === 'paid')
                                    <span class="badge bg-success">Paid ({{ strtoupper($order->payment_method) }})</span>
                                @elseif($order->payment_status === 'pending')
                                    <span class="badge bg-warning text-dark">Unpaid ({{ strtoupper($order->payment_method) }})</span>
                                @elseif($order->payment_status === 'failed')
                                    <span class="badge bg-danger">Failed</span>
                                @else
                                    <span class="badge bg-secondary">Refunded</span>
                                @endif
                            </td>
                            <td>
                                @if($order->order_status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($order->order_status === 'processing')
                                    <span class="badge bg-info text-dark">Processing</span>
                                @elseif($order->order_status === 'shipped')
                                    <span class="badge bg-primary">Shipped</span>
                                @elseif($order->order_status === 'delivered')
                                    <span class="badge bg-success">Delivered</span>
                                @else
                                    <span class="badge bg-danger">Cancelled</span>
                                @endif
                            </td>
                            <td><small class="text-muted">{{ $order->created_at->format('M d, Y H:i') }}</small></td>
                            <td class="text-end">
                                <a href="{{ route('admin.orders.invoice', $order->id) }}" target="_blank" class="btn btn-sm btn-outline-dark me-1" title="GST Tax Invoice">
                                    <i class="fa fa-file-invoice"></i>
                                </a>
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary me-1" title="View Order Details">
                                    <i class="fa fa-eye me-1"></i> View
                                </a>
                                <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this order record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Delete Order">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No customer orders found matching criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($orders->hasPages())
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} entries
            </div>
            <div>
                {{ $orders->links() }}
            </div>
        </div>
    @endif
</div>
@endsection

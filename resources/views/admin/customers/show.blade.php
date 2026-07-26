@extends('admin.layouts.master')

@section('title', 'Customer Profile - ' . $customer->name)

@section('content')
<!-- Header Card -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-3 shadow-sm" style="width: 60px; height: 60px;">
                {{ strtoupper(substr($customer->name, 0, 1)) }}
            </div>
            <div>
                <h4 class="fw-bold text-dark mb-1">{{ $customer->name }}</h4>
                <div class="d-flex align-items-center gap-3 text-muted small">
                    <span><i class="fa fa-envelope me-1"></i>{{ $customer->email }}</span>
                    @if($customer->phone)
                        <span><i class="fa fa-phone me-1"></i>{{ $customer->phone }}</span>
                    @endif
                    <span><i class="fa fa-calendar me-1"></i>Joined {{ $customer->created_at->format('M d, Y') }}</span>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <form action="{{ route('admin.customers.toggle-status', $customer->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn {{ $customer->status ? 'btn-outline-warning' : 'btn-outline-success' }} btn-sm">
                    <i class="fa {{ $customer->status ? 'fa-ban' : 'fa-check' }} me-1"></i> {{ $customer->status ? 'Deactivate Account' : 'Activate Account' }}
                </button>
            </form>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa fa-arrow-left me-1"></i> Back to Customers
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success mb-4">
        {{ session('success') }}
    </div>
@endif

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small font-weight-bold text-uppercase">Total Orders Placed</span>
                    <h3 class="fw-bold my-1 text-dark">{{ $customer->orders->count() }}</h3>
                    <small class="text-muted">Lifetime Orders</small>
                </div>
                <div class="bg-primary-subtle text-primary rounded-3 p-3">
                    <i class="fa fa-shopping-bag fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small font-weight-bold text-uppercase">Total Lifetime Spend</span>
                    <h3 class="fw-bold my-1 text-success">${{ number_format($totalSpent, 2) }}</h3>
                    <small class="text-success fw-semibold"><i class="fa fa-check-circle me-1"></i>Completed Transactions</small>
                </div>
                <div class="bg-success-subtle text-success rounded-3 p-3">
                    <i class="fa fa-sack-dollar fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Customer Order History Table -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 font-weight-bold text-dark"><i class="fa fa-history me-2 text-primary"></i>Customer Order History</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order Number</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Grand Total</th>
                        <th>Payment Status</th>
                        <th>Order Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customer->orders as $order)
                        <tr>
                            <td><span class="badge bg-dark font-monospace fs-6 px-2 py-1">{{ $order->order_number }}</span></td>
                            <td><small class="text-muted">{{ $order->created_at->format('M d, Y H:i') }}</small></td>
                            <td><span class="badge bg-secondary-subtle text-secondary">{{ $order->items->count() }} items</span></td>
                            <td class="fw-bold text-success">${{ number_format($order->grand_total, 2) }}</td>
                            <td>
                                @if($order->payment_status === 'paid')
                                    <span class="badge bg-success">Paid</span>
                                @else
                                    <span class="badge bg-warning text-dark">{{ ucfirst($order->payment_status) }}</span>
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
                            <td class="text-end">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary" title="View Order Invoice">
                                    <i class="fa fa-eye me-1"></i> View Order
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">This customer has not placed any orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

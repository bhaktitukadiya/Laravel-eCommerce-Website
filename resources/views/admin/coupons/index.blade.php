@extends('admin.layouts.master')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-ticket me-2"></i>Coupons</h5>
        <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus me-1"></i> Add Coupon
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-body bg-light border-bottom py-3">
        <form action="{{ route('admin.coupons.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="fa fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search coupon code..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-3">
                <select name="discount_type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Discount Types</option>
                    <option value="percent" {{ request('discount_type') === 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                    <option value="fixed" {{ request('discount_type') === 'fixed' ? 'selected' : '' }}>Fixed Amount ($)</option>
                </select>
            </div>

            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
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
                @if(request()->hasAny(['search', 'discount_type', 'status', 'per_page']))
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters"><i class="fa fa-rotate"></i></a>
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
                        <th>Code</th>
                        <th>Discount</th>
                        <th>Min Purchase</th>
                        <th>Max Discount</th>
                        <th>Validity Period</th>
                        <th>Usage</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupons as $coupon)
                        <tr>
                            <td>{{ $loop->iteration + ($coupons->currentPage() - 1) * $coupons->perPage() }}</td>
                            <td><span class="badge bg-dark font-monospace fs-6 px-2 py-1">{{ $coupon->code }}</span></td>
                            <td class="fw-bold text-success">
                                @if($coupon->discount_type === 'percent')
                                    {{ (float)$coupon->discount_value }}% OFF
                                @else
                                    ${{ number_format($coupon->discount_value, 2) }} OFF
                                @endif
                            </td>
                            <td>${{ number_format($coupon->min_purchase, 2) }}</td>
                            <td>
                                @if($coupon->max_discount)
                                    ${{ number_format($coupon->max_discount, 2) }}
                                @else
                                    <span class="text-muted">No Limit</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted d-block">
                                    Start: {{ $coupon->start_date ? $coupon->start_date->format('Y-m-d H:i') : 'Immediate' }}
                                </small>
                                <small class="text-muted d-block">
                                    End: {{ $coupon->end_date ? $coupon->end_date->format('Y-m-d H:i') : 'No Expiry' }}
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-secondary">
                                    {{ $coupon->used_count }} / {{ $coupon->total_use_limit ?? '∞' }}
                                </span>
                            </td>
                            <td>
                                @if($coupon->isValid())
                                    <span class="badge bg-success">Active</span>
                                @elseif(!$coupon->status)
                                    <span class="badge bg-danger">Disabled</span>
                                @else
                                    <span class="badge bg-warning text-dark">Expired / Limit Reached</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.coupons.edit', $coupon->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this coupon?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">No coupons match your search criteria. Click "Add Coupon" to create one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($coupons->hasPages())
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Showing {{ $coupons->firstItem() ?? 0 }} to {{ $coupons->lastItem() ?? 0 }} of {{ $coupons->total() }} entries
            </div>
            <div>
                {{ $coupons->links() }}
            </div>
        </div>
    @endif
</div>
@endsection

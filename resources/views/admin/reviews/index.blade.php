@extends('admin.layouts.master')

@section('title', 'Product Reviews Management')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-star me-2 text-warning"></i>Product Reviews</h5>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-body bg-light border-bottom py-3">
        <form action="{{ route('admin.reviews.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="fa fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Product, Customer, Comment..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-3">
                <select name="rating" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Ratings</option>
                    <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5 Stars ⭐⭐⭐⭐⭐</option>
                    <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4 Stars ⭐⭐⭐⭐</option>
                    <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3 Stars ⭐⭐⭐</option>
                    <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>2 Stars ⭐⭐</option>
                    <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>1 Star ⭐</option>
                </select>
            </div>

            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Approval</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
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
                @if(request()->hasAny(['search', 'rating', 'status', 'per_page']))
                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters"><i class="fa fa-rotate"></i></a>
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
                        <th>Product</th>
                        <th>Customer</th>
                        <th style="width: 130px;">Rating</th>
                        <th>Review Comment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end" style="width: 170px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $rev)
                        <tr>
                            <td>{{ $loop->iteration + ($reviews->currentPage() - 1) * $reviews->perPage() }}</td>
                            <td>
                                @if($rev->product)
                                    <div class="d-flex align-items-center gap-2">
                                        @if($rev->product->image)
                                            <img src="{{ \Illuminate\Support\Str::startsWith($rev->product->image, ['http://', 'https://']) ? $rev->product->image : asset('storage/' . $rev->product->image) }}" class="rounded border p-1 bg-white" style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded border p-1 text-muted text-center" style="width: 40px; height: 40px;"><i class="fa fa-image mt-1"></i></div>
                                        @endif
                                        <span class="fw-bold text-dark small text-truncate" style="max-width: 160px;">{{ $rev->product->name }}</span>
                                    </div>
                                @else
                                    <span class="text-muted small">Product Deleted</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark small">{{ $rev->user->name ?? 'Guest User' }}</div>
                                <small class="text-muted" style="font-size: 0.72rem;">{{ $rev->user->email ?? 'N/A' }}</small>
                            </td>
                            <td>
                                <div class="text-warning small text-nowrap">
                                    @for($s = 1; $s <= 5; $s++)
                                        <i class="fa {{ $s <= $rev->rating ? 'fa-star' : 'fa-star-o text-muted' }}"></i>
                                    @endfor
                                    <span class="fw-bold text-dark ms-1">({{ $rev->rating }}.0)</span>
                                </div>
                            </td>
                            <td>
                                <small class="text-dark d-block text-truncate" style="max-width: 260px;" title="{{ $rev->review }}">
                                    "{{ $rev->review ?: 'No comment provided.' }}"
                                </small>
                            </td>
                            <td>
                                @if($rev->status === 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($rev->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @else
                                    <span class="badge bg-danger">Rejected</span>
                                @endif
                            </td>
                            <td><small class="text-muted">{{ $rev->created_at->format('M d, Y') }}</small></td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ route('admin.reviews.show', $rev->id) }}" class="btn btn-sm btn-outline-info" title="View Review Details">
                                        <i class="fa fa-eye"></i>
                                    </a>

                                    @if($rev->status !== 'approved')
                                        <form action="{{ route('admin.reviews.toggle-status', $rev->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button class="btn btn-sm btn-outline-success" title="Approve Review">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if($rev->status !== 'rejected')
                                        <form action="{{ route('admin.reviews.toggle-status', $rev->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button class="btn btn-sm btn-outline-warning" title="Reject Review">
                                                <i class="fa fa-ban"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.reviews.destroy', $rev->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this review permanently?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="Delete Review">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No product reviews found matching criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($reviews->hasPages())
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Showing {{ $reviews->firstItem() ?? 0 }} to {{ $reviews->lastItem() ?? 0 }} of {{ $reviews->total() }} entries
            </div>
            <div>
                {{ $reviews->links() }}
            </div>
        </div>
    @endif
</div>
@endsection

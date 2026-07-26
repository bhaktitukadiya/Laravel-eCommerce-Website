@extends('admin.layouts.master')

@section('title', 'Newsletter Subscribers Management')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-paper-plane me-2 text-primary"></i>Newsletter Subscribers</h5>
        @can('subscriber.create')
            <a href="{{ route('admin.subscribers.send-mail') }}" class="btn btn-primary btn-sm px-3">
                <i class="fa fa-envelope-open-text me-1"></i> Send Email Campaign
            </a>
        @endcan
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-body bg-light border-bottom py-3">
        <form action="{{ route('admin.subscribers.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="fa fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search email address..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Subscription Statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active Subscribed</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Unsubscribed</option>
                </select>
            </div>

            <div class="col-md-3">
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
                @if(request()->hasAny(['search', 'status', 'per_page']))
                    <a href="{{ route('admin.subscribers.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters"><i class="fa fa-rotate"></i></a>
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

        @if(session('error'))
            <div class="alert alert-danger m-3">
                {{ session('error') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Email Address</th>
                        <th>Status</th>
                        <th>Subscribed Date</th>
                        <th class="text-end" style="width: 200px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subscribers as $sub)
                        <tr>
                            <td>{{ $loop->iteration + ($subscribers->currentPage() - 1) * $subscribers->perPage() }}</td>
                            <td>
                                <div class="fw-bold text-dark"><i class="fa fa-envelope text-muted me-2 small"></i>{{ $sub->email }}</div>
                            </td>
                            <td>
                                @if($sub->status)
                                    <span class="badge bg-success">Active Subscribed</span>
                                @else
                                    <span class="badge bg-secondary">Unsubscribed</span>
                                @endif
                            </td>
                            <td><small class="text-muted">{{ $sub->subscribed_at ? $sub->subscribed_at->format('M d, Y H:i') : 'N/A' }}</small></td>
                            <td class="text-end">
                                <div class="btn-group">
                                    @can('subscriber.create')
                                        @if($sub->status)
                                            <a href="{{ route('admin.subscribers.send-mail', ['subscriber_id' => $sub->id]) }}" class="btn btn-sm btn-outline-primary me-1" title="Send Direct Email">
                                                <i class="fa fa-paper-plane me-1"></i> Send Mail
                                            </a>
                                        @endif
                                    @endcan

                                    @can('subscriber.edit')
                                        <form action="{{ route('admin.subscribers.toggle-status', $sub->id) }}" method="POST" class="d-inline me-1">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $sub->status ? 'btn-outline-warning' : 'btn-outline-success' }}" title="{{ $sub->status ? 'Unsubscribe' : 'Mark Subscribed' }}">
                                                <i class="fa {{ $sub->status ? 'fa-ban' : 'fa-check' }}"></i>
                                            </button>
                                        </form>
                                    @endcan

                                    @can('subscriber.delete')
                                        <form action="{{ route('admin.subscribers.destroy', $sub->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this subscriber permanently?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Subscriber">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No newsletter subscribers found matching criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($subscribers->hasPages())
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Showing {{ $subscribers->firstItem() ?? 0 }} to {{ $subscribers->lastItem() ?? 0 }} of {{ $subscribers->total() }} entries
            </div>
            <div>
                {{ $subscribers->links() }}
            </div>
        </div>
    @endif
</div>
@endsection

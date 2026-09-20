@extends('admin.layouts.master')

@section('content')
<div class="row g-3 mb-4">
    <!-- Stat Cards -->
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 border-start border-4 border-primary">
            <div class="card-body p-3">
                <div class="text-muted small text-uppercase fw-bold">Total Inquiries</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 border-start border-4 border-danger">
            <div class="card-body p-3">
                <div class="text-muted small text-uppercase fw-bold">Unread / New</div>
                <div class="fs-4 fw-bold text-danger">{{ $unreadCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 border-start border-4 border-warning">
            <div class="card-body p-3">
                <div class="text-muted small text-uppercase fw-bold">In Progress</div>
                <div class="fs-4 fw-bold text-warning">{{ $inProgressCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 border-start border-4 border-success">
            <div class="card-body p-3">
                <div class="text-muted small text-uppercase fw-bold">Resolved / Closed</div>
                <div class="fs-4 fw-bold text-success">{{ $closedCount }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark">
            <i class="fa fa-envelope-open-text me-2 text-primary"></i>Contact Inquiries & Customer Conversations
        </h5>
        @if($unreadCount > 0)
            <span class="badge bg-danger px-3 py-2 rounded-pill">{{ $unreadCount }} Unread Message(s)</span>
        @endif
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-body bg-light border-bottom py-3">
        <form action="{{ route('admin.contact-messages.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="fa fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search customer, email, subject..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New Inquiries</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="replied" {{ request('status') === 'replied' ? 'selected' : '' }}>Replied</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Resolved / Closed</option>
                </select>
            </div>

            <div class="col-md-3">
                <div class="d-flex align-items-center">
                    <label class="form-label me-2 mb-0 text-nowrap small text-muted">Show:</label>
                    <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="10" {{ request('per_page', 15) == 10 ? 'selected' : '' }}>10 per page</option>
                        <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15 per page</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per page</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per page</option>
                    </select>
                </div>
            </div>

            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-secondary w-100"><i class="fa fa-filter me-1"></i> Filter</button>
                @if(request()->hasAny(['search', 'status', 'per_page', 'customer_id']))
                    <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters"><i class="fa fa-rotate"></i></a>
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
                        <th style="width: 80px;">Ticket #</th>
                        <th>Customer</th>
                        <th>Subject & Preview</th>
                        <th>Status</th>
                        <th>Replies</th>
                        <th>Date Received</th>
                        <th class="text-end" style="width: 140px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($messages as $msg)
                        <tr class="{{ !$msg->is_read ? 'table-warning bg-opacity-10 fw-semibold' : '' }}">
                            <td>
                                <span class="badge bg-dark">#{{ $msg->id }}</span>
                                @if(!$msg->is_read)
                                    <span class="badge bg-danger rounded-pill ms-1" title="Unread">New</span>
                                @endif
                            </td>
                            <td>
                                <div>
                                    <span class="text-dark fw-bold">{{ $msg->name }}</span>
                                    @if($msg->user_id)
                                        <span class="badge bg-primary-subtle text-primary border ms-1" style="font-size: 0.65rem;">Registered</span>
                                    @else
                                        <span class="badge bg-light text-muted border ms-1" style="font-size: 0.65rem;">Guest</span>
                                    @endif
                                </div>
                                <div class="small text-muted">{{ $msg->email }}</div>
                                @if($msg->phone)
                                    <div class="small text-secondary"><i class="fa fa-phone me-1"></i>{{ $msg->phone }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    <a href="{{ route('admin.contact-messages.show', $msg->id) }}" class="text-decoration-none text-dark">
                                        {{ $msg->subject }}
                                    </a>
                                </div>
                                <div class="small text-muted text-truncate" style="max-width: 350px;">
                                    {{ \Illuminate\Support\Str::limit($msg->message, 80) }}
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $msg->status_badge_class }}">
                                    {{ $msg->status_label }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="fa fa-comments me-1 text-secondary"></i> {{ $msg->replies_count }}
                                </span>
                            </td>
                            <td>
                                <div class="small text-dark">{{ $msg->created_at->format('M d, Y') }}</div>
                                <div class="small text-muted">{{ $msg->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.contact-messages.show', $msg->id) }}" class="btn btn-sm btn-primary me-1" title="Open Conversation">
                                    <i class="fa fa-reply me-1"></i> View
                                </a>
                                <form action="{{ route('admin.contact-messages.destroy', $msg->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this conversation thread?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="Delete Inquiry">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa fa-inbox fs-1 d-block mb-2 text-secondary"></i>
                                No contact inquiries found matching your filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($messages->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $messages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

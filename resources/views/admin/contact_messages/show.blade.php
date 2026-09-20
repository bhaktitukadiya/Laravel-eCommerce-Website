@extends('admin.layouts.master')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-outline-secondary btn-sm mb-2">
            <i class="fa fa-arrow-left me-1"></i> Back to Inquiries
        </a>
        <h4 class="fw-bold text-dark mb-0">
            Ticket #{{ $contactMessage->id }}: {{ $contactMessage->subject }}
        </h4>
        <span class="badge {{ $contactMessage->status_badge_class }} me-2">{{ $contactMessage->status_label }}</span>
        <small class="text-muted">Started {{ $contactMessage->created_at->format('M d, Y \a\t h:i A') }} ({{ $contactMessage->created_at->diffForHumans() }})</small>
    </div>
    
    <div class="d-flex gap-2">
        <!-- Quick Status Update Form -->
        <form action="{{ route('admin.contact-messages.status', $contactMessage->id) }}" method="POST" class="d-inline-flex gap-2">
            @csrf
            @method('PATCH')
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="new" {{ $contactMessage->status === 'new' ? 'selected' : '' }}>Mark as New</option>
                <option value="in_progress" {{ $contactMessage->status === 'in_progress' ? 'selected' : '' }}>Mark In Progress</option>
                <option value="replied" {{ $contactMessage->status === 'replied' ? 'selected' : '' }}>Mark Replied</option>
                <option value="closed" {{ $contactMessage->status === 'closed' ? 'selected' : '' }}>Mark Resolved / Closed</option>
            </select>
        </form>

        <form action="{{ route('admin.contact-messages.destroy', $contactMessage->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this inquiry and entire conversation?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete Conversation">
                <i class="fa fa-trash"></i>
            </button>
        </form>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row g-4">
    <!-- Conversation Timeline & Reply Area -->
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold text-dark">
                    <i class="fa fa-comments me-2 text-primary"></i>Conversation History ({{ $contactMessage->replies->count() }} messages)
                </h6>
            </div>
            <div class="card-body p-4 bg-light" style="max-height: 650px; overflow-y: auto;">
                <div class="d-flex flex-column gap-3">
                    @foreach($contactMessage->replies as $reply)
                        @if($reply->isAdmin())
                            <!-- Admin Reply Bubble (Right aligned) -->
                            <div class="d-flex flex-column align-items-end">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="badge bg-dark">Support Team (Admin)</span>
                                    <span class="fw-bold small text-dark">{{ $reply->sender_name }}</span>
                                    <small class="text-muted" style="font-size: 0.75rem;">{{ $reply->created_at->format('M d, h:i A') }}</small>
                                </div>
                                <div class="bg-primary text-white p-3 rounded-3 shadow-sm" style="max-width: 85%; border-bottom-right-radius: 2px !important;">
                                    <div style="white-space: pre-line; font-size: 0.92rem;">{{ $reply->message }}</div>
                                    @if($reply->attachment)
                                        <div class="mt-2 pt-2 border-top border-white border-opacity-25 small">
                                            <i class="fa fa-paperclip me-1"></i>
                                            <a href="{{ asset('storage/' . $reply->attachment) }}" target="_blank" class="text-white text-decoration-underline">
                                                View Attached File
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <!-- Customer Inquiry Bubble (Left aligned) -->
                            <div class="d-flex flex-column align-items-start">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 24px; height: 24px; font-size: 0.7rem;">
                                        {{ strtoupper(substr($reply->sender_name, 0, 1)) }}
                                    </div>
                                    <span class="fw-bold small text-dark">{{ $reply->sender_name }}</span>
                                    <span class="badge bg-light text-secondary border" style="font-size: 0.65rem;">Customer</span>
                                    <small class="text-muted" style="font-size: 0.75rem;">{{ $reply->created_at->format('M d, h:i A') }}</small>
                                </div>
                                <div class="bg-white text-dark p-3 rounded-3 shadow-sm border" style="max-width: 85%; border-bottom-left-radius: 2px !important;">
                                    <div style="white-space: pre-line; font-size: 0.92rem;">{{ $reply->message }}</div>
                                    @if($reply->attachment)
                                        <div class="mt-2 pt-2 border-top border-secondary border-opacity-25 small">
                                            <i class="fa fa-paperclip me-1 text-secondary"></i>
                                            <a href="{{ asset('storage/' . $reply->attachment) }}" target="_blank" class="text-primary text-decoration-underline">
                                                View Attached File
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Reply Box -->
            <div class="card-footer bg-white p-4 border-top">
                <h6 class="fw-bold text-dark mb-3">
                    <i class="fa fa-reply me-1 text-primary"></i> Send Reply to Customer
                </h6>
                <form action="{{ route('admin.contact-messages.reply', $contactMessage->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <textarea name="message" rows="4" class="form-control @error('message') is-invalid @enderror" placeholder="Type your response to {{ $contactMessage->name }}..." required>{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-md-5">
                            <label class="form-label small text-muted mb-1"><i class="fa fa-paperclip me-1"></i> Optional Attachment</label>
                            <input type="file" name="attachment" class="form-control form-control-sm @error('attachment') is-invalid @enderror">
                            @error('attachment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small text-muted mb-1">Update Ticket Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="replied" selected>Mark as Replied</option>
                                <option value="in_progress">Keep In Progress</option>
                                <option value="closed">Mark as Resolved & Closed</option>
                            </select>
                        </div>

                        <div class="col-md-3 text-end pt-3">
                            <button type="submit" class="btn btn-primary px-4 w-100">
                                <i class="fa fa-paper-plane me-1"></i> Send Reply
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Customer Details & Conversation Sidebar -->
    <div class="col-lg-4">
        <!-- Customer Info Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="mb-0 fw-bold text-dark"><i class="fa fa-user me-2 text-primary"></i>Customer Profile</h6>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-4" style="width: 50px; height: 50px;">
                        {{ strtoupper(substr($contactMessage->name, 0, 1)) }}
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">{{ $contactMessage->name }}</h6>
                        <small class="text-muted">{{ $contactMessage->email }}</small>
                    </div>
                </div>

                <ul class="list-group list-group-flush border-top border-bottom small mb-3">
                    <li class="list-group-item px-0 py-2 d-flex justify-content-between">
                        <span class="text-muted">Account Status:</span>
                        @if($contactMessage->user)
                            <span class="badge bg-success-subtle text-success border">Registered Customer</span>
                        @else
                            <span class="badge bg-light text-secondary border">Guest User</span>
                        @endif
                    </li>
                    <li class="list-group-item px-0 py-2 d-flex justify-content-between">
                        <span class="text-muted">Phone:</span>
                        <span class="fw-semibold">{{ $contactMessage->phone ?: 'Not provided' }}</span>
                    </li>
                    @if($contactMessage->user)
                        <li class="list-group-item px-0 py-2 d-flex justify-content-between">
                            <span class="text-muted">Total Orders Placed:</span>
                            <span class="badge bg-primary">{{ $contactMessage->user->orders->count() }} Orders</span>
                        </li>
                        <li class="list-group-item px-0 py-2 d-flex justify-content-between">
                            <span class="text-muted">Member Since:</span>
                            <span class="fw-semibold">{{ $contactMessage->user->created_at->format('M Y') }}</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <!-- Customer Other Threads (Customer-Wise Conversations) -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark">
                    <i class="fa fa-clock-rotate-left me-2 text-primary"></i>Customer History
                </h6>
                <span class="badge bg-secondary">{{ $customerOtherThreads->count() }} other</span>
            </div>
            <div class="card-body p-0">
                @if($customerOtherThreads->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($customerOtherThreads as $other)
                            <a href="{{ route('admin.contact-messages.show', $other->id) }}" class="list-group-item list-group-item-action p-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold small text-dark">#{{ $other->id }}: {{ \Illuminate\Support\Str::limit($other->subject, 25) }}</span>
                                    <span class="badge {{ $other->status_badge_class }}" style="font-size: 0.65rem;">{{ $other->status_label }}</span>
                                </div>
                                <div class="small text-muted">{{ $other->created_at->format('M d, Y') }}</div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="p-4 text-center text-muted small">
                        No other inquiry threads found for this customer.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

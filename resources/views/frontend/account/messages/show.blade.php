@extends('frontend.layouts.master')

@section('title', 'Ticket #' . $message->id . ' - ' . $message->subject)

@section('content')
<div class="container py-5">
    @include('frontend.layouts.breadcrumbs', [
        'items' => [
            'My Account' => route('customer.dashboard'),
            'Support Inquiries' => route('customer.messages.index'),
            'Ticket #' . $message->id => null,
        ]
    ])
    <div class="row g-4">
        <!-- Customer Account Sidebar -->
        <div class="col-md-3">
            @include('frontend.account.partials.sidebar')
        </div>

        <!-- Conversation Details Main Column -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ route('customer.messages.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-arrow-left me-1"></i> Back to Inquiries
                </a>
                <span class="badge {{ $message->status_badge_class }} px-3 py-2">Status: {{ $message->status_label }}</span>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card th-account-card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="fw-bold text-dark mb-1">
                        Ticket #{{ $message->id }}: {{ $message->subject }}
                    </h5>
                    <small class="text-muted">Inquiry opened on {{ $message->created_at->format('M d, Y \a\t h:i A') }}</small>
                </div>

                <!-- Chat Messages Stream -->
                <div class="card-body p-4 bg-light" style="max-height: 550px; overflow-y: auto;">
                    <div class="d-flex flex-column gap-3">
                        @foreach($message->replies as $reply)
                            @if($reply->isAdmin())
                                <!-- Admin Response (Left aligned) -->
                                <div class="d-flex flex-column align-items-start">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 26px; height: 26px; font-size: 0.75rem;">
                                            <i class="fa fa-headset"></i>
                                        </div>
                                        <span class="fw-bold small text-dark">{{ $reply->sender_name }} (Concierge Support)</span>
                                        <small class="text-muted" style="font-size: 0.75rem;">{{ $reply->created_at->format('M d, h:i A') }}</small>
                                    </div>
                                    <div class="th-chat-bubble-admin p-3 rounded-3 shadow-sm" style="max-width: 85%;">
                                        <div style="white-space: pre-line; font-size: 0.92rem;">{{ $reply->message }}</div>
                                        @if($reply->attachment)
                                            <div class="mt-2 pt-2 border-top border-secondary border-opacity-25 small">
                                                <i class="fa fa-paperclip me-1 text-secondary"></i>
                                                <a href="{{ asset('storage/' . $reply->attachment) }}" target="_blank" class="text-dark text-decoration-underline fw-semibold">
                                                    View Attachment
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <!-- Customer Message (Right aligned) -->
                                <div class="d-flex flex-column align-items-end">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="badge bg-light text-dark border" style="font-size: 0.65rem;">You</span>
                                        <span class="fw-bold small text-dark">{{ $reply->sender_name }}</span>
                                        <small class="text-muted" style="font-size: 0.75rem;">{{ $reply->created_at->format('M d, h:i A') }}</small>
                                    </div>
                                    <div class="th-chat-bubble-customer p-3 rounded-3 shadow-sm" style="max-width: 85%;">
                                        <div style="white-space: pre-line; font-size: 0.92rem;">{{ $reply->message }}</div>
                                        @if($reply->attachment)
                                            <div class="mt-2 pt-2 border-top border-white border-opacity-25 small">
                                                <i class="fa fa-paperclip me-1"></i>
                                                <a href="{{ asset('storage/' . $reply->attachment) }}" target="_blank" class="text-white text-decoration-underline">
                                                    View Attachment
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Customer Reply Form -->
                <div class="card-footer bg-white p-4 border-top">
                    <h6 class="fw-bold text-dark mb-3">
                        <i class="fa fa-reply me-1 text-dark"></i> Write a Follow-up Message
                    </h6>
                    <form action="{{ route('customer.messages.reply', $message->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <textarea name="message" rows="4" class="form-control @error('message') is-invalid @enderror" placeholder="Type your follow-up reply here..." required>{{ old('message') }}</textarea>
                            @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-3 align-items-center">
                            <div class="col-md-7">
                                <label class="form-label small text-muted mb-1"><i class="fa fa-paperclip me-1"></i> Optional Attachment</label>
                                <input type="file" name="attachment" class="form-control form-control-sm @error('attachment') is-invalid @enderror">
                                @error('attachment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-5 text-end pt-3">
                                <button type="submit" class="btn btn-dark px-4 w-100">
                                    <i class="fa fa-paper-plane me-1"></i> Send Follow-up
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

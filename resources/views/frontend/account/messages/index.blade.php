@extends('frontend.layouts.master')

@section('title', 'My Support Inquiries - ' . \App\Models\SiteSetting::get('site_name', 'ecommerce'))

@section('content')
<div class="container py-5">
    @include('frontend.layouts.breadcrumbs', [
        'items' => [
            'My Account' => route('customer.dashboard'),
            'Support Inquiries' => null,
        ]
    ])
    <div class="row g-4">
        <!-- Customer Account Sidebar -->
        <div class="col-md-3">
            @include('frontend.account.partials.sidebar')
        </div>

        <!-- Inquiries Main Content -->
        <div class="col-md-9">
            <div class="card th-account-card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold text-dark mb-0"><i class="fa fa-comments me-2 text-dark"></i>Support Inquiries & Conversations</h5>
                        <small class="text-muted">Track responses and communicate directly with our concierge team.</small>
                    </div>
                    <a href="{{ route('pages.contact') }}" class="btn btn-dark btn-sm">
                        <i class="fa fa-plus me-1"></i> New Inquiry
                    </a>
                </div>
                <div class="card-body p-0">
                    @if(session('success'))
                        <div class="alert alert-success m-3">
                            <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if($messages->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 90px;">Ticket #</th>
                                        <th>Subject</th>
                                        <th>Status</th>
                                        <th>Messages</th>
                                        <th>Last Update</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($messages as $msg)
                                        <tr>
                                            <td>
                                                <span class="badge bg-dark">#{{ $msg->id }}</span>
                                            </td>
                                            <td>
                                                <a href="{{ route('customer.messages.show', $msg->id) }}" class="text-dark fw-bold text-decoration-none">
                                                    {{ $msg->subject }}
                                                </a>
                                                <div class="small text-muted text-truncate" style="max-width: 320px;">
                                                    {{ \Illuminate\Support\Str::limit($msg->message, 70) }}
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
                                                <div class="small text-dark">{{ $msg->updated_at->format('M d, Y') }}</div>
                                                <div class="small text-muted">{{ $msg->updated_at->diffForHumans() }}</div>
                                            </td>
                                            <td class="text-end">
                                                <a href="{{ route('customer.messages.show', $msg->id) }}" class="btn btn-sm btn-outline-dark">
                                                    View Conversation
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fa fa-inbox fs-1 d-block mb-3 text-secondary"></i>
                            <h6 class="fw-bold">No support inquiries found</h6>
                            <p class="small text-muted mb-3">Need help with an order, styling advice, or have questions?</p>
                            <a href="{{ route('pages.contact') }}" class="btn btn-primary btn-sm">
                                <i class="fa fa-paper-plane me-1"></i> Contact Support Team
                            </a>
                        </div>
                    @endif
                </div>

                @if($messages->hasPages())
                    <div class="card-footer bg-white py-3">
                        {{ $messages->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

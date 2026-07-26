@extends('admin.layouts.master')

@section('title', 'Send Newsletter Email Campaign')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-paper-plane me-2 text-primary"></i>Compose Email Campaign</h5>
        <a href="{{ route('admin.subscribers.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left me-1"></i> Back to Subscribers
        </a>
    </div>
    <div class="card-body p-4">
        @if(session('error'))
            <div class="alert alert-danger mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.subscribers.send-mail') }}" method="POST">
            @csrf

            <!-- Target Selection -->
            <div class="card mb-4 bg-light border">
                <div class="card-header bg-white font-weight-bold text-dark"><i class="fa fa-users me-2 text-primary"></i>Recipients Selection</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold">Recipient Target <span class="text-danger">*</span></label>
                            <select name="recipient_type" id="recipient_type" class="form-select @error('recipient_type') is-invalid @enderror" onchange="toggleRecipientSelect(this.value)">
                                <option value="all" {{ old('recipient_type', $targetSubscriber ? 'selected' : 'all') === 'all' && !$targetSubscriber ? 'selected' : '' }}>All Active Subscribers ({{ $activeSubscribersCount }} recipients)</option>
                                <option value="selected" {{ old('recipient_type', $targetSubscriber ? 'selected' : '') === 'selected' ? 'selected' : '' }}>Single Specific Subscriber</option>
                            </select>
                            @error('recipient_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 {{ $targetSubscriber ? '' : 'd-none' }}" id="single_subscriber_wrapper">
                            <label for="subscriber_id" class="form-label font-weight-bold">Select Subscriber Email</label>
                            <input type="hidden" name="subscriber_id" value="{{ $targetSubscriber?->id }}">
                            <input type="text" class="form-control bg-white" readonly value="{{ $targetSubscriber?->email ?? 'Select subscriber from list' }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Email Subject -->
            <div class="mb-3">
                <label for="subject" class="form-label font-weight-bold text-dark">Email Subject Line <span class="text-danger">*</span></label>
                <input type="text" name="subject" id="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}" placeholder="e.g. Exclusive Flash Sale! 20% Off Your Next Purchase" required>
                @error('subject')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email Body Content -->
            <div class="mb-4">
                <label for="message" class="form-label font-weight-bold text-dark">Email Content / Message Body <span class="text-danger">*</span></label>
                <textarea name="message" id="message" rows="8" class="form-control @error('message') is-invalid @enderror" placeholder="Write your email announcement message here..." required>{{ old('message') }}</textarea>
                @error('message')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.subscribers.index') }}" class="btn btn-secondary px-4">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa fa-paper-plane me-1"></i> Send Email Campaign
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleRecipientSelect(val) {
    var wrapper = document.getElementById('single_subscriber_wrapper');
    if (val === 'selected') {
        wrapper.classList.remove('d-none');
    } else {
        wrapper.classList.add('d-none');
    }
}
</script>
@endsection

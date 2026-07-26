@extends('admin.layouts.master')

@section('title', 'Review Details')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-star me-2 text-warning"></i>Product Review Details</h5>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left me-1"></i> Back to Reviews
        </a>
    </div>
    <div class="card-body p-4">
        @if(session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-4">
            <!-- Left Column: Product & Customer Card -->
            <div class="col-md-5">
                <div class="card border-0 bg-light p-3 mb-3">
                    <small class="text-muted text-uppercase fw-bold d-block mb-2" style="font-size: 0.7rem;">Target Product</small>
                    @if($review->product)
                        <div class="d-flex align-items-center gap-3">
                            @if($review->product->image)
                                <img src="{{ \Illuminate\Support\Str::startsWith($review->product->image, ['http://', 'https://']) ? $review->product->image : asset('storage/' . $review->product->image) }}" class="rounded border p-1 bg-white" style="width: 65px; height: 65px; object-fit: cover;">
                            @else
                                <div class="bg-white rounded border p-2 text-muted text-center" style="width: 65px; height: 65px;"><i class="fa fa-image mt-2"></i></div>
                            @endif
                            <div>
                                <h6 class="fw-bold text-dark mb-1">{{ $review->product->name }}</h6>
                                <small class="text-muted font-monospace d-block">SKU: {{ $review->product->sku }}</small>
                                <span class="badge bg-primary-subtle text-primary">${{ number_format($review->product->price, 2) }}</span>
                            </div>
                        </div>
                    @else
                        <span class="text-muted">Product no longer exists.</span>
                    @endif
                </div>

                <div class="card border-0 bg-light p-3">
                    <small class="text-muted text-uppercase fw-bold d-block mb-2" style="font-size: 0.7rem;">Reviewer / Customer</small>
                    @if($review->user)
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-4" style="width: 48px; height: 48px;">
                                {{ strtoupper(substr($review->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">{{ $review->user->name }}</h6>
                                <small class="text-muted d-block"><i class="fa fa-envelope me-1"></i>{{ $review->user->email }}</small>
                            </div>
                        </div>
                    @else
                        <span class="text-muted">Submitted by Guest</span>
                    @endif
                </div>
            </div>

            <!-- Right Column: Star Rating, Comment & Status Action Form -->
            <div class="col-md-7">
                <div class="card border-0 shadow-xs p-4 mb-4 bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-warning fs-4">
                            @for($s = 1; $s <= 5; $s++)
                                <i class="fa {{ $s <= $review->rating ? 'fa-star' : 'fa-star-o text-muted' }}"></i>
                            @endfor
                            <span class="fw-bold text-dark fs-5 ms-2">{{ $review->rating }}.0 / 5.0</span>
                        </div>
                        <small class="text-muted"><i class="fa fa-clock me-1"></i>{{ $review->created_at->format('M d, Y H:i') }}</small>
                    </div>

                    <h6 class="fw-bold text-dark mb-2">Review Comment:</h6>
                    <div class="p-3 bg-light rounded border text-dark lead fs-6">
                        "{{ $review->review ?: 'No detailed written review was provided.' }}"
                    </div>
                </div>

                <!-- Update Status Form -->
                <div class="card border-0 shadow-xs p-4 bg-light">
                    <h6 class="fw-bold text-dark mb-3"><i class="fa fa-sliders me-2 text-primary"></i>Moderate Review Status</h6>
                    <form action="{{ route('admin.reviews.toggle-status', $review->id) }}" method="POST" class="row g-2 align-items-center">
                        @csrf
                        @method('PATCH')
                        <div class="col-md-8">
                            <select name="status" class="form-select">
                                <option value="approved" {{ $review->status === 'approved' ? 'selected' : '' }}>Approved (Visible on product page)</option>
                                <option value="pending" {{ $review->status === 'pending' ? 'selected' : '' }}>Pending Moderation</option>
                                <option value="rejected" {{ $review->status === 'rejected' ? 'selected' : '' }}>Rejected (Hidden from product page)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100"><i class="fa fa-save me-1"></i> Update Status</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

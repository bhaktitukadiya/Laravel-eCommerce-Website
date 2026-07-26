@extends('admin.layouts.master')

@section('title', 'Admin Profile Settings')

@section('content')
<!-- Admin Profile Header Card -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-2 shadow-sm" style="width: 70px; height: 70px;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h3 class="fw-bold text-dark mb-1">{{ $user->name }}</h3>
                <div class="d-flex align-items-center gap-3 text-muted small">
                    <span><i class="fa fa-envelope me-1"></i>{{ $user->email }}</span>
                    @if($user->phone)
                        <span><i class="fa fa-phone me-1"></i>{{ $user->phone }}</span>
                    @endif
                    <span><i class="fa fa-calendar me-1"></i>Joined {{ $user->created_at->format('M d, Y') }}</span>
                </div>
            </div>
        </div>

        <div>
            @foreach($user->roles as $role)
                <span class="badge bg-primary fs-6 px-3 py-2 me-1">
                    <i class="fa fa-shield-halved me-1"></i> {{ $role->name }}
                </span>
            @endforeach
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success mb-4">
        <i class="fa fa-circle-check me-1"></i> {{ session('success') }}
    </div>
@endif

<div class="row g-4 mb-4">
    <!-- Profile Information Form -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 font-weight-bold text-dark"><i class="fa fa-user-pen me-2 text-primary"></i>Profile Information</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label font-weight-bold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label font-weight-bold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="phone" class="form-label font-weight-bold">Phone Number</label>
                        <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="+1 234 567 890">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa fa-save me-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Security & Password Change Form -->
    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 font-weight-bold text-dark"><i class="fa fa-lock me-2 text-primary"></i>Update Password</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label font-weight-bold">Current Password <span class="text-danger">*</span></label>
                        <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" required placeholder="Enter current password">
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label font-weight-bold">New Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required placeholder="Minimum 8 characters">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label font-weight-bold">Confirm New Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="Repeat new password">
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa fa-key me-1"></i> Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- System Permissions Matrix Overview -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 font-weight-bold text-dark"><i class="fa fa-key me-2 text-primary"></i>Your Granted System Permissions</h6>
    </div>
    <div class="card-body p-4">
        <div class="d-flex flex-wrap gap-2">
            @forelse($user->getAllPermissions() as $perm)
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace p-2 small">
                    <i class="fa fa-check me-1"></i> {{ $perm->name }}
                </span>
            @empty
                <span class="text-muted">Super Admin permissions active.</span>
            @endforelse
        </div>
    </div>
</div>
@endsection

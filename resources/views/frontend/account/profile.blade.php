@extends('frontend.layouts.master')

@section('title', 'Profile & Security - ' . \App\Models\SiteSetting::get('site_name', 'ecommerce'))

@section('content')
<div class="container py-5">
    @include('frontend.layouts.breadcrumbs', [
        'items' => [
            'My Account' => route('customer.dashboard'),
            'Profile & Security' => null,
        ]
    ])
    <div class="row g-4">
        <!-- Customer Account Sidebar -->
        <div class="col-md-3">
            @include('frontend.account.partials.sidebar')
        </div>

        <!-- Profile & Password Settings Main Content -->
        <div class="col-md-9">
            <!-- ─── Form 1: Profile Information ─── -->
            <div class="card th-account-card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold text-dark mb-0"><i class="fa fa-user-gear me-2 text-dark"></i> Profile Details</h5>
                        <small class="text-muted">Update your personal contact information and public avatar.</small>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-dark alert-dismissible fade show mb-4 rounded-2" role="alert">
                            <i class="fa fa-circle-check me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Avatar Upload Section -->
                        <div class="d-flex align-items-center gap-4 mb-4 pb-3 border-bottom">
                            <div>
                                @if($user->avatar_url)
                                    <img id="avatarPreview" src="{{ $user->avatar_url }}" class="rounded-circle border shadow-sm" style="width: 80px; height: 80px; object-fit: cover;" onerror="this.classList.add('d-none'); document.getElementById('avatarFallback').classList.remove('d-none');">
                                    <div id="avatarFallback" class="th-account-avatar m-0 d-none" style="width: 80px; height: 80px; font-size: 1.8rem;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @else
                                    <div id="avatarFallback" class="th-account-avatar m-0" style="width: 80px; height: 80px; font-size: 1.8rem;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <img id="avatarPreview" src="" class="rounded-circle border shadow-sm d-none" style="width: 80px; height: 80px; object-fit: cover;">
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <label for="avatar" class="form-label small fw-semibold text-uppercase" style="letter-spacing: 0.05em;">Profile Picture</label>
                                <input type="file" name="avatar" id="avatar" class="form-control form-control-sm @error('avatar') is-invalid @enderror" accept="image/*" onchange="previewAvatar(event)">
                                <small class="text-muted d-block mt-1">PNG, JPG, or WebP (Square ratio recommended, Max 2MB).</small>
                                @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label small fw-semibold text-uppercase" style="letter-spacing: 0.05em;">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label small fw-semibold text-uppercase" style="letter-spacing: 0.05em;">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label small fw-semibold text-uppercase" style="letter-spacing: 0.05em;">Phone Number</label>
                                <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="+1 (555) 000-0000">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mt-4 pt-2">
                            <button type="submit" class="btn btn-dark px-4 py-2">
                                <i class="fa fa-save me-1"></i> Save Profile Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- ─── Form 2: Security & Password Modification ─── -->
            <div class="card th-account-card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold text-dark mb-0"><i class="fa fa-shield-halved me-2 text-dark"></i> Modify Password</h5>
                        <small class="text-muted">Ensure your account is using a secure and strong password.</small>
                    </div>
                </div>
                <div class="card-body p-4">
                    @if(session('password_success'))
                        <div class="alert alert-dark alert-dismissible fade show mb-4 rounded-2" role="alert">
                            <i class="fa fa-circle-check me-2"></i> {{ session('password_success') }}
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('customer.profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="current_password" class="form-label small fw-semibold text-uppercase" style="letter-spacing: 0.05em;">Current / Old Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" required placeholder="Enter current password">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('current_password')">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label small fw-semibold text-uppercase" style="letter-spacing: 0.05em;">New Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required placeholder="Min. 8 characters">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label small fw-semibold text-uppercase" style="letter-spacing: 0.05em;">Confirm New Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="Confirm new password">
                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_confirmation')">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-2">
                            <button type="submit" class="btn btn-dark px-4 py-2">
                                <i class="fa fa-key me-1"></i> Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewAvatar(event) {
    const input = event.target;
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('avatarPreview');
            const fallback = document.getElementById('avatarFallback');
            preview.src = e.target.result;
            preview.classList.remove('d-none');
            if (fallback) fallback.classList.add('d-none');
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
    } else {
        input.type = 'password';
    }
}
</script>
@endsection

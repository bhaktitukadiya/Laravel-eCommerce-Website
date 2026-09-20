@extends('frontend.layouts.master')

@section('title', 'Create Account - ' . \App\Models\SiteSetting::get('site_name', 'The Hanger'))

@section('content')
<div class="container py-5 my-3" style="max-width: 580px;">
    <div class="mb-4">
        @include('frontend.layouts.breadcrumbs', [
            'items' => [
                'Account' => null,
                'Create Account' => null,
            ]
        ])
    </div>
    <div class="p-4 p-md-5 border bg-white shadow-xs">
        <div class="text-center mb-4">
            <span class="text-uppercase small fw-bold text-muted d-block mb-1" style="letter-spacing: 0.15em;">Join The Hanger</span>
            <h2 class="th-serif display-6 fw-bold text-dark mb-2">Create an Account</h2>
            <p class="text-muted small">Enjoy 10% off your first order, track delivery progress, and save your favorite items.</p>
        </div>

        <!-- Social OAuth Registration Buttons -->
        <div class="d-flex flex-column gap-2 mb-4">
            <a href="{{ route('social.redirect', 'google') }}" class="btn btn-outline-dark rounded-0 d-flex align-items-center justify-content-center gap-2 py-2 small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.75rem;">
                <i class="fab fa-google"></i> Sign Up with Google
            </a>
            <a href="{{ route('social.redirect', 'github') }}" class="btn btn-outline-dark rounded-0 d-flex align-items-center justify-content-center gap-2 py-2 small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.75rem;">
                <i class="fab fa-github"></i> Sign Up with GitHub
            </a>
        </div>

        <div class="d-flex align-items-center my-4 text-muted">
            <hr class="flex-grow-1 border-secondary border-opacity-25 my-0">
            <span class="px-3 small text-uppercase font-monospace" style="font-size: 0.7rem; letter-spacing: 0.1em;">or with details</span>
            <hr class="flex-grow-1 border-secondary border-opacity-25 my-0">
        </div>

        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control rounded-0 @error('name') is-invalid @enderror" placeholder="e.g. John Doe" value="{{ old('name') }}" required autofocus style="font-size: 0.85rem; padding: 12px 14px;">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Email Address <span class="text-danger">*</span></label>
                <input type="email" name="email" id="email" class="form-control rounded-0 @error('email') is-invalid @enderror" placeholder="name@example.com" value="{{ old('email') }}" required style="font-size: 0.85rem; padding: 12px 14px;">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Phone Number</label>
                <input type="text" name="phone" id="phone" class="form-control rounded-0 @error('phone') is-invalid @enderror" placeholder="+1 555-0199" value="{{ old('phone') }}" style="font-size: 0.85rem; padding: 12px 14px;">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="password" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" id="password" class="form-control rounded-0 @error('password') is-invalid @enderror" placeholder="••••••••" required style="font-size: 0.85rem; padding: 12px 14px;">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Confirm Password <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control rounded-0" placeholder="••••••••" required style="font-size: 0.85rem; padding: 12px 14px;">
                </div>
            </div>

            <button type="submit" class="btn-th-solid w-100 py-3 mb-3">
                Create Account &rarr;
            </button>

            <div class="text-center pt-2">
                <span class="small text-muted">Already have an account?</span>
                <a href="{{ route('login') }}" class="small fw-bold text-dark text-decoration-underline ms-1">Sign in</a>
            </div>
        </form>
    </div>
</div>
@endsection

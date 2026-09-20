@extends('frontend.layouts.master')

@section('title', 'Sign In - ' . \App\Models\SiteSetting::get('site_name', 'The Hanger'))

@section('content')
<div class="container py-5 my-3" style="max-width: 520px;">
    <div class="mb-4">
        @include('frontend.layouts.breadcrumbs', [
            'items' => [
                'Account' => null,
                'Sign In' => null,
            ]
        ])
    </div>
    <div class="p-4 p-md-5 border bg-white shadow-xs">
        <div class="text-center mb-4">
            <span class="text-uppercase small fw-bold text-muted d-block mb-1" style="letter-spacing: 0.15em;">Welcome Back</span>
            <h2 class="th-serif display-6 fw-bold text-dark mb-2">Customer Sign In</h2>
            <p class="text-muted small">Sign in to access your orders, saved wishlist, and fast checkout.</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4 small rounded-0" role="alert">
                <i class="fa fa-circle-xmark me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-dark alert-dismissible fade show mb-4 small rounded-0" role="alert">
                <i class="fa fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Social OAuth Sign In Buttons -->
        <div class="d-flex flex-column gap-2 mb-4">
            <a href="{{ route('social.redirect', 'google') }}" class="btn btn-outline-dark rounded-0 d-flex align-items-center justify-content-center gap-2 py-2 small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.75rem;">
                <i class="fab fa-google"></i> Continue with Google
            </a>
            <a href="{{ route('social.redirect', 'github') }}" class="btn btn-outline-dark rounded-0 d-flex align-items-center justify-content-center gap-2 py-2 small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.75rem;">
                <i class="fab fa-github"></i> Continue with GitHub
            </a>
        </div>

        <div class="d-flex align-items-center my-4 text-muted">
            <hr class="flex-grow-1 border-secondary border-opacity-25 my-0">
            <span class="px-3 small text-uppercase font-monospace" style="font-size: 0.7rem; letter-spacing: 0.1em;">or with email</span>
            <hr class="flex-grow-1 border-secondary border-opacity-25 my-0">
        </div>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label small fw-bold text-uppercase" style="letter-spacing: 0.05em;">Email Address <span class="text-danger">*</span></label>
                <input type="email" name="email" id="email" class="form-control rounded-0 @error('email') is-invalid @enderror" placeholder="name@example.com" value="{{ old('email') }}" required autofocus style="font-size: 0.85rem; padding: 12px 14px;">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="password" class="form-label small fw-bold text-uppercase mb-0" style="letter-spacing: 0.05em;">Password <span class="text-danger">*</span></label>
                </div>
                <input type="password" name="password" id="password" class="form-control rounded-0 @error('password') is-invalid @enderror" placeholder="••••••••" required style="font-size: 0.85rem; padding: 12px 14px;">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input rounded-0" id="remember" name="remember">
                    <label class="form-check-label small text-muted" for="remember">Remember me</label>
                </div>
            </div>

            <button type="submit" class="btn-th-solid w-100 py-3 mb-3">
                Sign In &rarr;
            </button>

            <div class="text-center pt-2">
                <span class="small text-muted">Don't have an account yet?</span>
                <a href="{{ route('register') }}" class="small fw-bold text-dark text-decoration-underline ms-1">Create an account</a>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('frontend.layouts.master')

@section('title', 'Create Account - ' . \App\Models\SiteSetting::get('site_name', 'ecommerce'))

@section('content')
<style>
    .google-auth-container {
        min-height: 85vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
        padding: 40px 15px;
    }
    .google-card-large {
        background: #ffffff;
        border: 1px solid #dadce0;
        border-radius: 28px;
        width: 100%;
        max-width: 580px;
        padding: 40px 40px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
    }
    .google-logo-svg {
        width: 48px;
        height: 48px;
        margin-bottom: 16px;
    }
    .google-title {
        font-size: 1.5rem;
        font-weight: 500;
        color: #202124;
        margin-bottom: 4px;
        letter-spacing: -0.5px;
    }
    .google-subtitle {
        font-size: 0.95rem;
        color: #5f6368;
        margin-bottom: 28px;
    }
    .google-btn-primary {
        background-color: #1a73e8;
        color: #ffffff;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 10px 28px;
        border-radius: 20px;
        border: none;
        transition: background-color 0.2s, box-shadow 0.2s;
    }
    .google-btn-primary:hover {
        background-color: #1557b0;
        color: #ffffff;
        box-shadow: 0 1px 3px rgba(60,64,67,0.3);
    }
    .google-social-btn {
        background-color: #ffffff;
        color: #3c4043;
        border: 1px solid #dadce0;
        font-weight: 500;
        font-size: 0.9rem;
        padding: 10px 16px;
        border-radius: 20px;
        transition: background-color 0.2s, border-color 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    .google-social-btn:hover {
        background-color: #f8f9fa;
        border-color: #d2e3fc;
        color: #174ea6;
    }
    .form-floating > .form-control:focus ~ label,
    .form-floating > .form-control:not(:placeholder-shown) ~ label {
        color: #1a73e8;
    }
    .form-control:focus {
        border-color: #1a73e8;
        box-shadow: 0 0 0 2px rgba(26, 115, 232, 0.2);
    }
    .google-link {
        color: #1a73e8;
        font-weight: 600;
        text-decoration: none;
        font-size: 0.9rem;
    }
    .google-link:hover {
        color: #1557b0;
        text-decoration: underline;
    }
</style>

<div class="google-auth-container">
    <div class="google-card-large">
        <!-- Google Multi-Color G Logo SVG -->
        <div class="text-center">
            <svg class="google-logo-svg" viewBox="0 0 48 48">
                <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.13-.44-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
            </svg>

            <h1 class="google-title">Create your Account</h1>
            <p class="google-subtitle">to continue to <strong>{{ \App\Models\SiteSetting::get('site_name', 'ecommerce') }}</strong></p>
        </div>

        <!-- Social OAuth Registration Buttons -->
        <div class="d-flex flex-column gap-2 mb-4">
            <a href="{{ route('social.redirect', 'google') }}" class="google-social-btn w-100">
                <svg width="20" height="20" viewBox="0 0 48 48">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.13-.44-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                </svg>
                <span>Sign up with Google</span>
            </a>

            <a href="{{ route('social.redirect', 'github') }}" class="google-social-btn w-100">
                <i class="fab fa-github fs-5 text-dark"></i>
                <span>Sign up with GitHub</span>
            </a>
        </div>

        <div class="d-flex align-items-center my-4 text-muted">
            <hr class="flex-grow-1 border-secondary-subtle my-0">
            <span class="px-3 small text-uppercase font-weight-bold" style="font-size: 0.75rem; letter-spacing: 0.5px;">or enter details</span>
            <hr class="flex-grow-1 border-secondary-subtle my-0">
        </div>

        <!-- Google Material Form -->
        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <!-- Full Name Input -->
            <div class="form-floating mb-3">
                <input type="text" name="name" id="floatingName" class="form-control @error('name') is-invalid @enderror" placeholder="Full name" value="{{ old('name') }}" required autofocus>
                <label for="floatingName">Full name</label>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email Address Input -->
            <div class="form-floating mb-3">
                <input type="email" name="email" id="floatingEmail" class="form-control @error('email') is-invalid @enderror" placeholder="name@example.com" value="{{ old('email') }}" required>
                <label for="floatingEmail">Email address</label>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Phone Input -->
            <div class="form-floating mb-3">
                <input type="text" name="phone" id="floatingPhone" class="form-control @error('phone') is-invalid @enderror" placeholder="Phone" value="{{ old('phone') }}">
                <label for="floatingPhone">Mobile phone number (optional)</label>
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password & Confirm Password Row -->
            <div class="row g-2 mb-4">
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="password" name="password" id="floatingPassword" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required>
                        <label for="floatingPassword">Password</label>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="password" name="password_confirmation" id="floatingConfirmPassword" class="form-control" placeholder="Confirm Password" required>
                        <label for="floatingConfirmPassword">Confirm password</label>
                    </div>
                </div>
            </div>

            <!-- Bottom Action Row: Sign in instead (Left) & Next (Right) -->
            <div class="d-flex justify-content-between align-items-center pt-2">
                <a href="{{ route('login') }}" class="google-link">Sign in instead</a>
                <button type="submit" class="google-btn-primary">
                    Next
                </button>
            </div>
        </form>

        <div class="mt-5 pt-3 border-top text-center text-muted" style="font-size: 0.75rem;">
            <span>English (United States)</span> &bull; 
            <a href="#" class="text-muted text-decoration-none mx-1">Help</a> &bull; 
            <a href="#" class="text-muted text-decoration-none mx-1">Privacy</a> &bull; 
            <a href="#" class="text-muted text-decoration-none mx-1">Terms</a>
        </div>
    </div>
</div>
@endsection

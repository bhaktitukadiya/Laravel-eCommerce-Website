<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - {{ config('app.name', 'Store Admin') }}</title>
    
    @if($siteFavicon = \App\Models\SiteSetting::get('site_favicon'))
        <link rel="icon" href="{{ asset('storage/' . $siteFavicon) }}">
    @else
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">
    @endif
    
    <!-- CoreUI CSS & FontAwesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.0.0/dist/css/coreui.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ebedef;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            max-width: 900px;
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        .brand-panel {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }
    </style>
</head>
<body>
    <div class="container px-3">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 login-card">
                    <div class="row g-0">
                        <!-- Left Side: Brand Panel -->
                        <div class="col-md-5 brand-panel text-center">
                            <div class="bg-white text-primary rounded-circle p-3 mb-3 d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 75px; height: 75px;">
                                <i class="fa fa-shopping-bag fs-1"></i>
                            </div>
                            <h2 class="fw-bold mb-2 text-uppercase">{{ \App\Models\SiteSetting::get('site_name', 'ecommerce') }}</h2>
                            <p class="text-white-50 mb-4 small">Store Management & Administration Panel</p>
                            
                            <div class="mt-4 p-3 bg-white bg-opacity-10 rounded-3 text-start small border border-white border-opacity-10">
                                <div class="fw-bold mb-1"><i class="fa fa-key me-1"></i> Demo Admin Login:</div>
                                <div>Email: <code>tukadiyabhakti233@gmail.com</code></div>
                                <div>Password: <code>password</code></div>
                            </div>
                        </div>

                        <!-- Right Side: Login Form -->
                        <div class="col-md-7 bg-white p-4 p-lg-5">
                            <h4 class="fw-bold text-dark mb-1">Welcome Back</h4>
                            <p class="text-muted small mb-4">Sign in to your administrator account to continue.</p>

                            @if(session('status'))
                                <div class="alert alert-success small py-2">
                                    {{ session('status') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger small py-2 mb-3">
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('admin.login.store') }}" method="POST">
                                @csrf

                                <!-- Email Address -->
                                <div class="mb-3">
                                    <label for="email" class="form-label font-weight-bold small text-muted">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted"><i class="fa fa-envelope"></i></span>
                                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', 'tukadiyabhakti233@gmail.com') }}" placeholder="admin@example.com" required autofocus>
                                    </div>
                                </div>

                                <!-- Password -->
                                <div class="mb-3">
                                    <label for="password" class="form-label font-weight-bold small text-muted">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted"><i class="fa fa-lock"></i></span>
                                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                                    </div>
                                </div>

                                <!-- Remember Me -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                                        <label class="form-check-input-label small text-muted" for="remember_me">
                                            Remember me on this device
                                        </label>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2 font-weight-bold shadow-sm">
                                    <i class="fa fa-right-to-bracket me-2"></i> Sign In to Admin Panel
                                </button>
                            </form>

                            <div class="mt-4 pt-3 border-top text-center text-muted small">
                                &copy; {{ date('Y') }} {{ config('app.name', 'Store Admin') }}. All rights reserved.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

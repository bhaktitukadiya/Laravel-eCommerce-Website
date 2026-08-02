<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Shop Online') - {{ \App\Models\SiteSetting::get('site_name', 'ecommerce') }}</title>

    @if($siteFavicon = \App\Models\SiteSetting::get('site_favicon'))
        <link rel="icon" href="{{ asset('storage/' . $siteFavicon) }}">
    @endif

    <!-- Bootstrap 5 CSS & FontAwesome 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            color: #2c4152;
        }
        .ajio-topbar {
            background-color: #2c4152;
            color: #ffffff;
            font-size: 0.78rem;
            padding: 6px 0;
        }
        .ajio-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e9ecef;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }
        .brand-logo-text {
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: 1px;
            color: #2c4152;
            text-transform: uppercase;
            text-decoration: none;
        }
        .search-input-group .form-control {
            border-radius: 20px 0 0 20px;
            background-color: #f4f6f8;
            border: 1px solid #e2e8f0;
            padding-left: 20px;
            font-size: 0.9rem;
        }
        .search-input-group .btn {
            border-radius: 0 20px 20px 0;
            background-color: #f4f6f8;
            border: 1px solid #e2e8f0;
            border-left: none;
            color: #6c757d;
        }
        .product-card {
            border: 1px solid #edf2f7;
            border-radius: 12px;
            overflow: hidden;
            background: #ffffff;
            transition: all 0.25s ease;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.08);
            border-color: #cbd5e1;
        }
        .product-card .img-wrapper {
            position: relative;
            padding-top: 110%;
            overflow: hidden;
            background: #f8fafc;
        }
        .product-card .img-wrapper img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .product-card:hover .img-wrapper img {
            transform: scale(1.06);
        }
        .badge-discount {
            background-color: #e53e3e;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.72rem;
            padding: 4px 8px;
            border-radius: 4px;
        }
        .ajio-footer {
            background-color: #2c4152;
            color: #e2e8f0;
            padding-top: 50px;
            padding-bottom: 30px;
        }
        .ajio-footer h6 {
            color: #ffffff;
            font-weight: 700;
            margin-bottom: 20px;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }
        .ajio-footer a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.88rem;
            display: block;
            margin-bottom: 8px;
            transition: color 0.2s;
        }
        .ajio-footer a:hover {
            color: #ffffff;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- AJIO Top Announcement Bar -->
    <div class="ajio-topbar">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <i class="fa fa-truck-fast me-1 text-warning"></i> Free Delivery on Orders Above {{ format_currency(500) }} | 100% Original Products
            </div>
            <div class="d-flex gap-3">
                <a href="{{ route('shop.index') }}" class="text-white text-decoration-none">Store Locator</a>
                <a href="#" class="text-white text-decoration-none">Help & Customer Support</a>
            </div>
        </div>
    </div>

    <!-- Header Navigation -->
    @include('frontend.layouts.header')

    <!-- Main Content Body -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('frontend.layouts.footer')

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

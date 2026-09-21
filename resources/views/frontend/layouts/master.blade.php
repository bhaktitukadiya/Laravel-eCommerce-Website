<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Shop Online') - {{ \App\Models\SiteSetting::get('site_name', 'YourWish') }}</title>

    @if($siteFavicon = \App\Models\SiteSetting::get('site_favicon'))
        <link rel="icon" href="{{ asset('storage/' . $siteFavicon) }}">
    @else
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="alternate icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">
    @endif

    <!-- Bootstrap 5 CSS & FontAwesome 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    
    <!-- Google Fonts: Playfair Display (Serif) & Inter (Sans-serif) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

    <style>
        :root {
            --th-font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --th-font-serif: 'Playfair Display', Georgia, serif;
            --th-black: #111111;
            --th-dark: #1e1e1e;
            --th-white: #ffffff;
            --th-gray-bg: #f8f8f8;
            --th-gray-light: #f3f3f4;
            --th-gray-border: #e6e6e6;
            --th-gray-muted: #737373;
            --th-red: #d32f2f;
            --th-transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Global Reset & Typography */
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            font-family: var(--th-font-sans);
            background-color: var(--th-white);
            color: var(--th-black);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            line-height: 1.6;
        }

        h1, h2, h3, h4, h5, h6, .th-serif, .brand-logo-text {
            font-family: var(--th-font-serif);
            font-weight: 700;
            color: var(--th-black);
            letter-spacing: -0.02em;
        }

        a {
            color: var(--th-black);
            text-decoration: none;
            transition: var(--th-transition);
        }
        a:hover {
            color: var(--th-black);
            opacity: 0.75;
        }

        /* Top Announcement Notification Bar */
        .th-topbar {
            background-color: var(--th-black);
            color: var(--th-white);
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 9px 0;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .th-topbar a {
            color: var(--th-white);
            opacity: 0.85;
        }
        .th-topbar a:hover {
            opacity: 1;
        }

        /*  Sticky Header */
        .th-header {
            background-color: var(--th-white);
            border-bottom: 1px solid var(--th-gray-border);
            position: sticky;
            top: 0;
            z-index: 1030;
            padding: 18px 0;
            transition: var(--th-transition);
        }
        .th-header.scrolled {
            padding: 12px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        }

        .brand-logo-text {
            font-size: 1.85rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            display: inline-block;
            line-height: 1;
        }

        /* Hamburger Menu Trigger */
        .th-menu-trigger {
            background: none;
            border: none;
            padding: 0;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--th-black);
            transition: var(--th-transition);
        }
        .th-menu-trigger:hover {
            opacity: 0.6;
        }
        .th-hamburger-icon {
            display: flex;
            flex-direction: column;
            gap: 4px;
            width: 18px;
        }
        .th-hamburger-icon span {
            display: block;
            width: 100%;
            height: 2px;
            background-color: var(--th-black);
            transition: var(--th-transition);
        }

        /* Header Navigation Shortcuts */
        .th-header-nav-link {
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 6px 12px;
            color: var(--th-black);
        }
        .th-header-nav-link:hover {
            opacity: 0.6;
        }

        /* Header Utility Icons */
        .th-header-icon {
            color: var(--th-black);
            font-size: 1.15rem;
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            transition: var(--th-transition);
        }
        .th-header-icon:hover {
            opacity: 0.6;
            color: var(--th-black);
        }
        .th-badge-count {
            position: absolute;
            top: 2px;
            right: 0px;
            font-size: 0.6rem;
            font-weight: 700;
            background-color: var(--th-black);
            color: var(--th-white);
            border-radius: 50%;
            width: 16px;
            height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        /*  Buttons */
        .btn-th-solid {
            background-color: var(--th-black);
            color: var(--th-white);
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            padding: 13px 28px;
            border: 1px solid var(--th-black);
            border-radius: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: var(--th-transition);
            cursor: pointer;
            text-decoration: none;
        }
        .btn-th-solid:hover {
            background-color: var(--th-white);
            color: var(--th-black);
            border-color: var(--th-black);
        }

        .btn-th-outline {
            background-color: transparent;
            color: var(--th-black);
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            padding: 13px 28px;
            border: 1px solid var(--th-black);
            border-radius: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: var(--th-transition);
            cursor: pointer;
            text-decoration: none;
        }
        .btn-th-outline:hover {
            background-color: var(--th-black);
            color: var(--th-white);
        }

        .btn-th-sm {
            padding: 9px 18px;
            font-size: 0.72rem;
        }

        /* Category Hero Subheader (Category / Shop pages) */
        .th-category-hero {
            background-color: var(--th-gray-bg);
            padding: 45px 0 35px 0;
            border-bottom: 1px solid var(--th-gray-border);
            margin-bottom: 30px;
        }
        .th-category-banner {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--th-gray-border);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            background: #ffffff;
            margin-top: 24px;
        }
        .th-category-banner img {
            width: 100%;
            max-height: 280px;
            object-fit: cover;
            object-position: center;
            display: block;
        }
        .th-breadcrumbs-wrapper {
            margin-bottom: 16px;
        }
        .th-breadcrumbs {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--th-gray-muted);
            line-height: 1.5;
        }
        .th-breadcrumb-link {
            color: var(--th-gray-muted);
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .th-breadcrumb-link:hover {
            color: var(--th-black);
            text-decoration: underline;
        }
        .th-breadcrumb-separator {
            font-size: 0.7rem;
            color: #b0b0b0;
            user-select: none;
        }
        .th-breadcrumb-current {
            color: var(--th-black);
            max-width: 320px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .th-breadcrumbs a {
            color: var(--th-gray-muted);
        }
        .th-breadcrumbs a:hover {
            color: var(--th-black);
        }
        .th-category-title {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 10px;
            line-height: 1.1;
        }
        .th-category-desc {
            color: var(--th-gray-muted);
            font-size: 0.95rem;
            max-width: 680px;
            margin-bottom: 24px;
        }

        /* Subcategories Pill Navigation */
        .th-subcategory-nav {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            white-space: nowrap;
            padding-bottom: 5px;
            scrollbar-width: none;
        }
        .th-subcategory-nav::-webkit-scrollbar {
            display: none;
        }
        .th-subcat-pill {
            display: inline-block;
            padding: 8px 20px;
            background-color: var(--th-white);
            border: 1px solid var(--th-gray-border);
            color: var(--th-black);
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            transition: var(--th-transition);
        }
        .th-subcat-pill:hover, .th-subcat-pill.active {
            background-color: var(--th-black);
            color: var(--th-white);
            border-color: var(--th-black);
        }

        /* Controls & Filter Bar */
        .th-controls-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid var(--th-gray-border);
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .th-filter-trigger-btn {
            background: none;
            border: 1px solid var(--th-black);
            padding: 8px 18px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--th-transition);
        }
        .th-filter-trigger-btn:hover {
            background-color: var(--th-black);
            color: var(--th-white);
        }

        .th-grid-switcher {
            display: flex;
            gap: 6px;
        }
        .th-grid-btn {
            background: none;
            border: 1px solid var(--th-gray-border);
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--th-gray-muted);
            transition: var(--th-transition);
        }
        .th-grid-btn.active, .th-grid-btn:hover {
            border-color: var(--th-black);
            color: var(--th-black);
        }

        /*  Product Card */
        .th-product-card {
            position: relative;
            background: var(--th-white);
            transition: var(--th-transition);
            margin-bottom: 30px;
        }
        .th-card-image-wrapper {
            position: relative;
            padding-top: 130%; /* 3:4 portrait fashion ratio */
            overflow: hidden;
            background-color: var(--th-gray-bg);
            margin-bottom: 14px;
        }
        .th-card-image-wrapper img.img-primary {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.4s ease;
        }
        .th-card-image-wrapper img.img-hover-reveal {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.4s ease;
        }
        .th-product-card:hover .th-card-image-wrapper img.img-primary {
            transform: scale(1.04);
        }
        .th-product-card:hover .th-card-image-wrapper img.img-hover-reveal {
            opacity: 1;
            transform: scale(1.04);
        }

        /* Product Badges */
        .th-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 3;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 4px 8px;
            line-height: 1;
        }
        .th-badge-sale {
            background-color: var(--th-black);
            color: var(--th-white);
        }
        .th-badge-discount {
            background-color: var(--th-red);
            color: var(--th-white);
        }

        /* Floating Wishlist Button */
        .th-wishlist-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 3;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--th-black);
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            padding: 0;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }
        .th-wishlist-btn:hover {
            background-color: var(--th-black);
            color: var(--th-white);
            border-color: var(--th-black);
            transform: scale(1.12);
        }
        .th-wishlist-btn.active,
        .th-wishlist-btn.wishlisted {
            background-color: #ffffff;
            color: #ef4444 !important;
            border-color: #fecdd3;
            box-shadow: 0 3px 10px rgba(239, 68, 68, 0.22);
        }
        .th-wishlist-btn.active:hover,
        .th-wishlist-btn.wishlisted:hover {
            background-color: #fee2e2;
            color: #dc2626 !important;
            border-color: #f87171;
            transform: scale(1.15);
        }
        .th-wishlist-btn.active i,
        .th-wishlist-btn.wishlisted i,
        .th-wishlist-btn i.fa-solid.fa-heart {
            color: #ef4444 !important;
            animation: heartPulse 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        @keyframes heartPulse {
            0% { transform: scale(0.7); }
            50% { transform: scale(1.3); }
            100% { transform: scale(1); }
        }

        /* ─── Customer Account & Inquiries Theme ─── */
        .th-account-card {
            border: 1px solid rgba(0, 0, 0, 0.08) !important;
            border-radius: 8px !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04) !important;
        }
        .th-account-avatar {
            width: 72px;
            height: 72px;
            background: #111827;
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.6rem;
            margin: 0 auto 12px;
            box-shadow: 0 4px 12px rgba(17, 24, 39, 0.2);
            border: 2px solid #ffffff;
        }
        .th-account-nav .list-group-item {
            color: #4b5563;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 13px 18px;
            border: none;
            border-left: 3px solid transparent;
            transition: all 0.2s ease;
            background: transparent;
        }
        .th-account-nav .list-group-item:hover {
            background-color: #f3f4f6;
            color: #111827;
            border-left-color: #9ca3af;
        }
        .th-account-nav .list-group-item.active {
            background-color: #111827 !important;
            color: #ffffff !important;
            border-color: #111827 !important;
            border-left-color: #111827 !important;
            box-shadow: 0 2px 6px rgba(17, 24, 39, 0.15);
        }
        .th-account-nav .list-group-item.active i {
            color: #ffffff !important;
        }
        .th-chat-bubble-customer {
            background-color: #111827 !important;
            color: #ffffff !important;
            box-shadow: 0 2px 8px rgba(17, 24, 39, 0.15);
            border-bottom-right-radius: 2px !important;
        }
        .th-chat-bubble-admin {
            background-color: #ffffff !important;
            color: #111827 !important;
            border: 1px solid rgba(0, 0, 0, 0.08) !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            border-bottom-left-radius: 2px !important;
        }

        /* Hover Overlay Action Bar */
        .th-card-actions {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            display: flex;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(4px);
            transform: translateY(100%);
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 4;
            border-top: 1px solid var(--th-gray-border);
        }
        .th-product-card:hover .th-card-actions {
            transform: translateY(0);
        }
        .th-action-btn {
            flex: 1;
            padding: 10px 5px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background: none;
            border: none;
            color: var(--th-black);
            cursor: pointer;
            transition: var(--th-transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
        .th-action-btn:not(:last-child) {
            border-right: 1px solid var(--th-gray-border);
        }
        .th-action-btn:hover {
            background-color: var(--th-black);
            color: var(--th-white);
        }

        /* Card Content / Meta */
        .th-card-brand {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--th-gray-muted);
            margin-bottom: 4px;
            display: block;
        }
        .th-card-title {
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
            font-family: var(--th-font-sans);
        }
        .th-card-price {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--th-black);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .th-card-price .original-price {
            color: var(--th-gray-muted);
            text-decoration: line-through;
            font-size: 0.85rem;
            font-weight: 400;
        }

        /* Offcanvas Drawers */
        .offcanvas {
            border: none !important;
            box-shadow: 0 0 50px rgba(0, 0, 0, 0.12);
        }
        .offcanvas-header {
            padding: 24px 30px;
            border-bottom: 1px solid var(--th-gray-border);
        }
        .offcanvas-title {
            font-family: var(--th-font-serif);
            font-weight: 700;
            font-size: 1.45rem;
            letter-spacing: -0.01em;
        }
        .offcanvas-body {
            padding: 28px 30px;
        }
        .th-close-btn {
            background: none;
            border: none;
            font-size: 1.3rem;
            color: var(--th-black);
            cursor: pointer;
            padding: 0;
            transition: var(--th-transition);
        }
        .th-close-btn:hover {
            opacity: 0.5;
        }

        /* Free Shipping Progress Meter */
        .th-free-shipping-box {
            background-color: var(--th-gray-bg);
            border: 1px solid var(--th-gray-border);
            padding: 14px 16px;
            margin-bottom: 20px;
        }
        .th-progress-bar {
            height: 4px;
            background-color: var(--th-gray-border);
            overflow: hidden;
            margin-top: 8px;
        }
        .th-progress-fill {
            height: 100%;
            background-color: var(--th-black);
            transition: width 0.4s ease;
        }

        /* Search Full-screen Overlay & Live Suggestions */
        .th-search-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(8px);
            z-index: 2000;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            opacity: 0;
            visibility: hidden;
            transition: var(--th-transition);
            padding: 80px 20px 40px 20px;
            overflow-y: auto;
        }
        .th-search-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .th-search-input {
            border: none;
            border-bottom: 2px solid var(--th-black);
            font-family: var(--th-font-serif);
            font-size: 2.2rem;
            font-weight: 600;
            padding: 12px 0;
            width: 100%;
            max-width: 720px;
            background: none;
            text-align: center;
            outline: none;
            color: var(--th-black);
        }
        .th-search-close {
            position: absolute;
            top: 30px;
            right: 35px;
            font-size: 2rem;
            cursor: pointer;
            transition: var(--th-transition);
            color: var(--th-black);
        }
        .th-search-close:hover {
            opacity: 0.5;
        }

        /* Search Suggestions Box */
        .th-suggestions-panel {
            width: 100%;
            max-width: 760px;
            margin-top: 25px;
            text-align: left;
        }
        .th-suggestion-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 14px;
            border: 1px solid transparent;
            background: var(--th-white);
            transition: var(--th-transition);
            text-decoration: none;
            color: var(--th-black);
        }
        .th-suggestion-item:hover {
            background: var(--th-gray-bg);
            border-color: var(--th-gray-border);
            color: var(--th-black);
            transform: translateX(4px);
        }
        .th-suggestion-img {
            width: 48px;
            height: 60px;
            object-fit: cover;
            border: 1px solid var(--th-gray-border);
            flex-shrink: 0;
        }
        .th-suggestion-brand {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--th-gray-muted);
        }
        .th-suggestion-title {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 2px;
            line-height: 1.3;
        }
        .th-suggestion-price {
            font-size: 0.85rem;
            font-weight: 700;
        }

        /*  Footer */
        .th-footer {
            background-color: var(--th-black);
            color: #a3a3a3;
            padding-top: 80px;
            padding-bottom: 40px;
            font-size: 0.85rem;
            border-top: 1px solid var(--th-gray-border);
            margin-top: auto;
        }
        .th-footer h6 {
            color: var(--th-white);
            font-family: var(--th-font-serif);
            font-weight: 600;
            font-size: 1.15rem;
            margin-bottom: 25px;
            letter-spacing: 0;
        }
        .th-footer a {
            color: #a3a3a3;
            display: block;
            margin-bottom: 12px;
        }
        .th-footer a:hover {
            color: var(--th-white);
        }

        /* Filter Accordions inside Drawer */
        .th-filter-heading {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 15px;
            padding-bottom: 6px;
            border-bottom: 1px solid var(--th-gray-border);
        }
        .form-check-input:checked {
            background-color: var(--th-black);
            border-color: var(--th-black);
        }
        .form-check-input:focus {
            box-shadow: 0 0 0 0.2rem rgba(0, 0, 0, 0.1);
            border-color: var(--th-black);
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Active Cart & Categories Data -->
    @php
        $cart = \App\Services\CartService::getCart();
        $globalCategories = \App\Models\Category::where('status', true)->with('subCategories')->get();
        $freeShippingThreshold = 500;
        $remainingForFree = max(0, $freeShippingThreshold - ($cart->subtotal ?? 0));
        $freePercent = min(100, round((($cart->subtotal ?? 0) / $freeShippingThreshold) * 100));
    @endphp

    <!-- 1. Top Announcement Notification Bar -->
    <div class="th-topbar">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                Free Worldwide Express Shipping on Orders Above {{ format_currency($freeShippingThreshold) }}
            </div>
            <div class="d-flex gap-4 d-none d-md-flex">
                <a href="{{ route('pages.faq') }}"><i class="fa fa-circle-question me-1"></i> Help & FAQs</a>
                <a href="{{ route('pages.contact') }}"><i class="fa fa-headset me-1"></i> Support</a>
            </div>
        </div>
    </div>

    <!-- 2.  Header Navigation -->
    @include('frontend.layouts.header')

    <!-- 3. Main Body Content -->
    <main class="flex-grow-1">
        @if(session('warning'))
            <div class="container mt-3">
                <div class="alert alert-warning alert-dismissible fade show rounded-0 d-flex align-items-center justify-content-between shadow-xs mb-3" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-triangle-exclamation text-warning-emphasis me-2 fs-5"></i>
                        <span class="small fw-semibold">{{ session('warning') }}</span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <!-- 4.  Footer -->
    @include('frontend.layouts.footer')

    <!-- 5. Left Off-canvas Navigation Menu Drawer -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="menuDrawer" aria-labelledby="menuDrawerLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="menuDrawerLabel">Navigation</h5>
            <button type="button" class="th-close-btn" data-bs-dismiss="offcanvas" aria-label="Close"><i class="fa fa-xmark"></i></button>
        </div>
        <div class="offcanvas-body">
            <!-- Search Trigger inside Menu -->
            <div class="mb-4">
                <form action="{{ route('shop.index') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control rounded-0" placeholder="Search products..." style="font-size: 0.85rem;">
                        <button class="btn btn-dark rounded-0 px-3" type="submit"><i class="fa fa-magnifying-glass"></i></button>
                    </div>
                </form>
            </div>

            <!-- Primary Navigation Links -->
            <ul class="list-unstyled mb-4">
                <li class="mb-3"><a href="{{ route('home') }}" class="th-serif fs-4 fw-bold">Home</a></li>
                <li class="mb-3"><a href="{{ route('shop.index') }}" class="th-serif fs-4 fw-bold">Shop All</a></li>
                <li class="mb-3"><a href="{{ route('wishlist.index') }}" class="th-serif fs-4 fw-bold">My Wishlist</a></li>
                <li class="mb-3"><a href="{{ route('customer.orders') }}" class="th-serif fs-4 fw-bold">Track Order</a></li>
                <li class="mb-3"><a href="{{ route('pages.faq') }}" class="th-serif fs-4 fw-bold">Help & FAQs</a></li>
                <li class="mb-3"><a href="{{ route('pages.contact') }}" class="th-serif fs-4 fw-bold">Contact Support</a></li>
            </ul>

            <!-- Shop By Category Hierarchy -->
            <div class="th-filter-heading">Departments</div>
            <div class="list-unstyled mb-4">
                @foreach($globalCategories as $cat)
                    <div class="mb-2">
                        <div class="d-flex justify-content-between align-items-center py-1">
                            <a href="{{ route('shop.index', ['category' => $cat->id]) }}" class="fw-semibold text-dark">
                                {{ $cat->name }}
                            </a>
                            @if($cat->subCategories->count() > 0)
                                <a class="text-muted small" data-bs-toggle="collapse" href="#subCatNav_{{ $cat->id }}" role="button" aria-expanded="false">
                                    <i class="fa fa-chevron-down"></i>
                                </a>
                            @endif
                        </div>
                        @if($cat->subCategories->count() > 0)
                            <div class="collapse ps-3 py-1" id="subCatNav_{{ $cat->id }}">
                                @foreach($cat->subCategories as $sub)
                                    <a href="{{ route('shop.index', ['category' => $cat->id, 'subcategory' => $sub->id]) }}" class="d-block py-1 small text-muted">
                                        &bull; {{ $sub->name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Sale Promo Banner in Drawer -->
            <div class="p-3 bg-dark text-white text-center mt-4">
                <span class="small text-uppercase fw-bold text-white-50 d-block mb-1" style="letter-spacing: 0.1em;">Limited Time</span>
                <h5 class="th-serif text-white mb-2">Mid-Season Sale</h5>
                <p class="small text-white-50 mb-3">Up to 70% off selected designer pieces.</p>
                <a href="{{ route('shop.index', ['on_sale' => 1]) }}" class="btn btn-light rounded-0 btn-sm text-uppercase fw-bold w-100">Shop Sale</a>
            </div>
        </div>
    </div>

    <!-- 6. Right Off-canvas Shopping Bag Mini-Cart Drawer -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartDrawer" aria-labelledby="cartDrawerLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="cartDrawerLabel">Shopping Bag ({{ $cart->total_items }})</h5>
            <button type="button" class="th-close-btn" data-bs-dismiss="offcanvas" aria-label="Close"><i class="fa fa-xmark"></i></button>
        </div>
        <div class="offcanvas-body d-flex flex-column h-100">
            <!-- Free Shipping Progress Tracker -->
            <div class="th-free-shipping-box">
                <div class="small fw-semibold">
                    @if($remainingForFree <= 0)
                        <i class="fa fa-circle-check text-success me-1"></i> You've unlocked <strong>Free Express Shipping!</strong>
                    @else
                        Add <strong>{{ format_currency($remainingForFree) }}</strong> more for Free Shipping!
                    @endif
                </div>
                <div class="th-progress-bar">
                    <div class="th-progress-fill" style="width: {{ $freePercent }}%;"></div>
                </div>
            </div>

            @if($cart->items->count() > 0)
                <!-- Cart Items Scrollable List -->
                <div class="flex-grow-1 overflow-y-auto pe-1">
                    @foreach($cart->items as $item)
                        <div class="d-flex gap-3 pb-3 mb-3 border-bottom align-items-center">
                            @if($item->product && $item->product->image)
                                <img src="{{ \Illuminate\Support\Str::startsWith($item->product->image, ['http://', 'https://']) ? $item->product->image : asset('storage/' . $item->product->image) }}" style="width: 65px; height: 75px; object-fit: cover; border: 1px solid var(--th-gray-border);" alt="{{ $item->product->name }}">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="width: 65px; height: 75px; border: 1px solid var(--th-gray-border);"><i class="fa fa-image"></i></div>
                            @endif
                            <div class="flex-grow-1">
                                <a href="{{ route('shop.show', $item->product_id) }}" class="fw-semibold text-dark d-block small mb-1">{{ $item->product->name ?? 'Product' }}</a>
                                <div class="text-muted small">Qty: {{ $item->quantity }} &times; {{ format_currency($item->price) }}</div>
                                <div class="fw-bold text-dark mt-1">{{ format_currency($item->subtotal) }}</div>
                            </div>
                            <div>
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn text-danger btn-sm p-0" title="Remove item"><i class="fa-regular fa-trash-can"></i></button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Drawer Bottom Subtotal & CTAs -->
                <div class="mt-auto pt-3 border-top bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-uppercase small fw-bold text-muted" style="letter-spacing: 0.1em;">Subtotal:</span>
                        <h4 class="fw-bold mb-0 text-dark th-serif">{{ format_currency($cart->subtotal) }}</h4>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('cart.index') }}" class="btn-th-outline text-center text-decoration-none">View Bag</a>
                        <a href="{{ route('checkout.index') }}" class="btn-th-solid text-center text-decoration-none">Proceed To Checkout &rarr;</a>
                    </div>
                </div>
            @else
                <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted py-5">
                    <i class="fa-solid fa-bag-shopping fs-1 mb-3"></i>
                    <p class="mb-0">Your shopping bag is currently empty.</p>
                    <a href="{{ route('shop.index') }}" class="btn-th-solid text-center mt-4" style="width: auto;">Start Shopping</a>
                </div>
            @endif
        </div>
    </div>

    <!-- 7. Full-Screen Search Modal Overlay -->
    <div id="searchDrawer" class="th-search-overlay">
        <div class="th-search-close" onclick="toggleSearchDrawer(false)"><i class="fa fa-xmark"></i></div>
        <form action="{{ route('shop.index') }}" method="GET" class="w-100 d-flex flex-column align-items-center" id="searchForm" onsubmit="return handleSearchSubmit(event)">
            <span class="text-uppercase small fw-bold text-muted mb-3" style="letter-spacing: 0.15em;">Search Our Entire Store</span>
            <input type="text" name="search" id="thSearchInput" class="th-search-input mb-3" placeholder="Type keyword &amp; press enter..." autocomplete="off" oninput="debouncedSearch(this.value)">
            <div class="d-flex gap-2 flex-wrap justify-content-center text-muted small mb-3" id="trendingKeywords">
                <span class="fw-bold text-dark">Trending:</span>
                <a href="{{ route('shop.index', ['search' => 'Denim']) }}" class="text-decoration-underline text-muted">Denim</a>
                <a href="{{ route('shop.index', ['search' => 'Jacket']) }}" class="text-decoration-underline text-muted">Jacket</a>
                <a href="{{ route('shop.index', ['search' => 'Shoes']) }}" class="text-decoration-underline text-muted">Shoes</a>
                <a href="{{ route('shop.index', ['search' => 'Watch']) }}" class="text-decoration-underline text-muted">Watch</a>
                <a href="{{ route('shop.index', ['search' => 'Shirt']) }}" class="text-decoration-underline text-muted">Shirt</a>
            </div>
        </form>

        <!-- Live Suggestions Panel -->
        <div class="th-suggestions-panel" id="thSuggestionsPanel" style="display:none;">

            <!-- Loading Spinner -->
            <div id="thSearchLoading" class="text-center py-3 text-muted small d-none">
                <i class="fa fa-spinner fa-spin me-1"></i> Searching...
            </div>

            <!-- Category Matches -->
            <div id="thCategorySuggestions" class="mb-3" style="display:none;">
                <div class="text-uppercase fw-bold small text-muted mb-2 pb-1 border-bottom" style="letter-spacing: 0.1em; font-size: 0.68rem;">
                    <i class="fa fa-tag me-1"></i> Departments
                </div>
                <div id="thCategoryList" class="d-flex flex-wrap gap-2"></div>
            </div>

            <!-- Product Matches -->
            <div id="thProductSuggestions" style="display:none;">
                <div class="text-uppercase fw-bold small text-muted mb-2 pb-1 border-bottom" style="letter-spacing: 0.1em; font-size: 0.68rem;">
                    <i class="fa fa-box me-1"></i> Products
                </div>
                <div id="thProductList" class="d-flex flex-column gap-1"></div>
            </div>

            <!-- View All Results Button -->
            <div id="thViewAllBtn" class="mt-3 text-center" style="display:none;">
                <a id="thViewAllLink" href="#" class="btn-th-solid" style="width: auto; display: inline-block;">
                    View All Results <i class="fa fa-arrow-right ms-1"></i>
                </a>
            </div>

            <!-- No Results -->
            <div id="thNoResults" class="text-center py-3 text-muted small d-none">
                <i class="fa fa-search fa-lg mb-2 d-block"></i>
                No products found for "<span id="thNoResultsQuery"></span>". Try a different keyword.
            </div>
        </div>
    </div>

    <!-- 8.  Quick View Modal -->
    <div class="modal fade" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content rounded-0 border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 p-md-5 pt-0">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-6">
                            <div class="th-card-image-wrapper" style="padding-top: 100%;">
                                <img id="qvImage" src="" class="img-primary" alt="Product Preview">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <small id="qvBrand" class="th-card-brand">Brand</small>
                            <h3 id="qvTitle" class="th-serif mb-2">Product Name</h3>
                            
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div id="qvPrice" class="fs-4 fw-bold text-dark">$0.00</div>
                                <div id="qvOriginalPrice" class="text-muted text-decoration-line-through fs-6"></div>
                                <span id="qvDiscountBadge" class="th-badge th-badge-discount position-static d-none">-20% OFF</span>
                            </div>

                            <p id="qvDescription" class="text-muted small mb-4">Description...</p>

                            <form id="qvForm" action="" method="POST">
                                @csrf
                                <div class="d-flex gap-3 mb-4">
                                    <div style="width: 90px;">
                                        <input type="number" name="quantity" class="form-control rounded-0 text-center" value="1" min="1">
                                    </div>
                                    <button type="submit" class="btn-th-solid flex-grow-1">
                                        <i class="fa fa-cart-plus me-1"></i> Add To Bag
                                    </button>
                                </div>
                            </form>

                            <a id="qvFullDetailsLink" href="#" class="small text-uppercase fw-bold text-dark text-decoration-underline" style="letter-spacing: 0.08em;">
                                View Full Product Details &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ─── Header Scroll Effect ───────────────────────────────────────────
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.th-header');
            if (header) {
                header.classList.toggle('scrolled', window.scrollY > 40);
            }
        });

        // ─── Search Overlay Toggle ──────────────────────────────────────────
        function toggleSearchDrawer(show) {
            const overlay = document.getElementById('searchDrawer');
            if (show) {
                overlay.classList.add('active');
                setTimeout(() => {
                    const input = document.getElementById('thSearchInput');
                    if (input) input.focus();
                }, 150);
            } else {
                overlay.classList.remove('active');
                clearSuggestions();
                const input = document.getElementById('thSearchInput');
                if (input) input.value = '';
            }
        }

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const overlay = document.getElementById('searchDrawer');
                if (overlay && overlay.classList.contains('active')) {
                    toggleSearchDrawer(false);
                }
            }
        });

        // ─── Live Search / Suggestions ─────────────────────────────────────
        const SUGGESTIONS_URL = '{{ route("shop.suggestions") }}';
        let searchDebounceTimer = null;

        function debouncedSearch(query) {
            clearTimeout(searchDebounceTimer);
            const q = query.trim();
            if (q.length < 2) {
                clearSuggestions();
                return;
            }
            // Show panel & loading state
            document.getElementById('thSuggestionsPanel').style.display = 'block';
            document.getElementById('trendingKeywords').style.display = 'none';
            document.getElementById('thSearchLoading').classList.remove('d-none');
            document.getElementById('thProductSuggestions').style.display = 'none';
            document.getElementById('thCategorySuggestions').style.display = 'none';
            document.getElementById('thViewAllBtn').style.display = 'none';
            document.getElementById('thNoResults').classList.add('d-none');

            searchDebounceTimer = setTimeout(() => fetchSuggestions(q), 280);
        }

        function fetchSuggestions(query) {
            fetch(`${SUGGESTIONS_URL}?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => renderSuggestions(data, query))
                .catch(() => {
                    document.getElementById('thSearchLoading').classList.add('d-none');
                });
        }

        function renderSuggestions(data, query) {
            document.getElementById('thSearchLoading').classList.add('d-none');

            // Categories
            const catSection = document.getElementById('thCategorySuggestions');
            const catList    = document.getElementById('thCategoryList');
            if (data.categories && data.categories.length > 0) {
                catList.innerHTML = data.categories.map(cat =>
                    `<a href="${cat.url}" class="badge text-bg-light border text-dark fw-semibold px-3 py-2 text-decoration-none" style="font-size:0.78rem;">
                        <i class="fa fa-tag me-1 text-muted"></i>${escapeHtml(cat.name)}
                    </a>`
                ).join('');
                catSection.style.display = 'block';
            } else {
                catSection.style.display = 'none';
            }

            // Products
            const prodSection = document.getElementById('thProductSuggestions');
            const prodList    = document.getElementById('thProductList');
            if (data.products && data.products.length > 0) {
                prodList.innerHTML = data.products.map(p =>
                    `<a href="${p.url}" class="th-suggestion-item text-decoration-none">
                        <img src="${p.image}" class="th-suggestion-img" alt="${escapeHtml(p.name)}" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\\'http://www.w3.org/2000/svg\\' width=\\'48\\' height=\\'60\\'%3E%3Crect width=\\'48\\' height=\\'60\\' fill=\\'%23f5f5f5\\'/%3E%3C/svg%3E'">
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="th-suggestion-brand">${escapeHtml(p.brand)}${p.category ? ' &middot; ' + escapeHtml(p.category) : ''}</div>
                            <div class="th-suggestion-title">${highlightMatch(p.name, query)}</div>
                            <div class="th-suggestion-price">
                                ${p.price}
                                ${p.original_price ? `<span class="text-muted text-decoration-line-through fw-normal ms-1" style="font-size:0.78rem;">${p.original_price}</span>` : ''}
                                ${p.discount > 0 ? `<span class="ms-1 text-danger fw-bold" style="font-size:0.73rem;">-${p.discount}% OFF</span>` : ''}
                            </div>
                        </div>
                        <i class="fa fa-chevron-right text-muted small flex-shrink-0"></i>
                    </a>`
                ).join('');
                prodSection.style.display = 'block';
            } else {
                prodSection.style.display = 'none';
            }

            // "View All" button
            const viewAllBtn  = document.getElementById('thViewAllBtn');
            const viewAllLink = document.getElementById('thViewAllLink');
            if (data.total > 0) {
                viewAllLink.href = data.all_url;
                viewAllLink.innerHTML = `View All <strong>${data.total}</strong> Result${data.total !== 1 ? 's' : ''} for "<strong>${escapeHtml(query)}</strong>" <i class="fa fa-arrow-right ms-1"></i>`;
                viewAllBtn.style.display = 'block';
            } else {
                viewAllBtn.style.display = 'none';
            }

            // No results
            const noResults = document.getElementById('thNoResults');
            if (data.total === 0) {
                document.getElementById('thNoResultsQuery').textContent = query;
                noResults.classList.remove('d-none');
            } else {
                noResults.classList.add('d-none');
            }
        }

        function clearSuggestions() {
            document.getElementById('thSuggestionsPanel').style.display = 'none';
            document.getElementById('trendingKeywords').style.display = 'flex';
            document.getElementById('thSearchLoading').classList.add('d-none');
            document.getElementById('thProductSuggestions').style.display = 'none';
            document.getElementById('thCategorySuggestions').style.display = 'none';
            document.getElementById('thViewAllBtn').style.display = 'none';
            document.getElementById('thNoResults').classList.add('d-none');
        }

        function handleSearchSubmit(e) {
            const q = document.getElementById('thSearchInput').value.trim();
            if (q.length === 0) { e.preventDefault(); return false; }
            return true;
        }

        function escapeHtml(str) {
            const d = document.createElement('div');
            d.appendChild(document.createTextNode(str || ''));
            return d.innerHTML;
        }

        function highlightMatch(text, query) {
            const safe  = escapeHtml(text);
            const safeQ = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            return safe.replace(new RegExp(`(${safeQ})`, 'gi'), '<mark class="bg-warning bg-opacity-25 rounded px-0">$1</mark>');
        }

        // ─── Quick View Modal ───────────────────────────────────────────────
        function openQuickView(data) {
            document.getElementById('qvBrand').innerText = data.brand || 'Brand';
            document.getElementById('qvTitle').innerText = data.name || 'Product';
            document.getElementById('qvImage').src = data.image || '';
            document.getElementById('qvPrice').innerText = data.priceFormatted || '$0.00';

            const origPriceEl = document.getElementById('qvOriginalPrice');
            const discBadgeEl = document.getElementById('qvDiscountBadge');
            if (data.originalPriceFormatted) {
                origPriceEl.innerText = data.originalPriceFormatted;
                origPriceEl.classList.remove('d-none');
            } else {
                origPriceEl.classList.add('d-none');
            }

            if (data.discountPercentage > 0) {
                discBadgeEl.innerText = '-' + data.discountPercentage + '% OFF';
                discBadgeEl.classList.remove('d-none');
            } else {
                discBadgeEl.classList.add('d-none');
            }

            document.getElementById('qvDescription').innerText = data.description || '';
            document.getElementById('qvForm').action = '/cart/add/' + data.id;
            document.getElementById('qvFullDetailsLink').href = '/products/' + data.id;

            const qvModal = new bootstrap.Modal(document.getElementById('quickViewModal'));
            qvModal.show();
        }

        // ─── Global Wishlist AJAX Toggle Handler ─────────────────────────────
        document.addEventListener('submit', function(e) {
            const form = e.target.closest('.th-wishlist-form');
            if (!form) return;

            e.preventDefault();
            const btn = form.querySelector('button');
            const icon = btn ? btn.querySelector('i') : null;
            const textSpan = form.querySelector('.wishlist-btn-text');
            const url = form.action;
            const token = form.querySelector('input[name="_token"]')?.value || '{{ csrf_token() }}';

            if (btn) btn.style.transform = 'scale(0.85)';

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: new URLSearchParams(new FormData(form)).toString()
            })
            .then(res => {
                if (res.status === 401) {
                    window.location.href = '{{ route('login') }}';
                    return null;
                }
                return res.json();
            })
            .then(data => {
                if (!data) return;
                const isWish = data.is_wishlisted;
                const productId = form.dataset.productId;

                // Sync all matching product cards on current view
                document.querySelectorAll(`.th-wishlist-form[data-product-id="${productId}"]`).forEach(f => {
                    const b = f.querySelector('button');
                    const ic = b ? b.querySelector('i') : null;
                    const txt = f.querySelector('.wishlist-btn-text');

                    if (isWish) {
                        if (b) {
                            b.classList.add('active', 'wishlisted', 'text-danger');
                            b.classList.remove('text-dark');
                            b.setAttribute('title', 'Remove from Wishlist');
                        }
                        if (ic) ic.className = 'fa-solid fa-heart text-danger';
                        if (txt) txt.innerText = 'In Wishlist (Saved)';
                    } else {
                        if (b) {
                            b.classList.remove('active', 'wishlisted', 'text-danger');
                            if (txt) b.classList.add('text-dark');
                            b.setAttribute('title', 'Save to Wishlist');
                        }
                        if (ic) ic.className = 'fa-regular fa-heart';
                        if (txt) txt.innerText = 'Save to Wishlist';
                    }
                });

                // Update Header Badge Counter in Real-Time
                document.querySelectorAll('.wishlist-count-badge').forEach(badge => {
                    if (data.count > 0) {
                        badge.innerText = data.count;
                        badge.classList.remove('d-none');
                    } else {
                        badge.innerText = '0';
                        badge.classList.add('d-none');
                    }
                });

                if (btn) btn.style.transform = '';
            })
            .catch(() => {
                form.submit();
            });
        });
    </script>
</body>
</html>

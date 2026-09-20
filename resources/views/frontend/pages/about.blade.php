@extends('frontend.layouts.master')
@section('title', 'About Us')
@section('content')

{{-- Page Hero --}}
<div style="background-color: var(--th-gray-bg); border-bottom: 1px solid var(--th-gray-border); padding: 50px 0 60px;">
    <div class="container">
        <div class="mb-4 d-flex justify-content-center">
            @include('frontend.layouts.breadcrumbs', [
                'items' => [
                    'About Us' => null,
                ]
            ])
        </div>
        <div class="text-center">
            <span class="text-uppercase small fw-bold text-muted d-block mb-2" style="letter-spacing: 0.2em;">Our Story</span>
            <h1 class="th-serif display-4 mb-3">About The Hanger</h1>
        <p class="lead text-secondary mx-auto" style="max-width: 600px;">
            Where modern luxury meets conscious craftsmanship. Every piece we offer is a story of heritage, quality, and timeless style.
        </p>
    </div>
</div>

{{-- Brand Mission --}}
<div class="container py-6" style="padding-top: 80px; padding-bottom: 80px;">
    <div class="row align-items-center g-5 mb-6">
        <div class="col-lg-6">
            <span class="text-uppercase small fw-bold text-muted d-block mb-2" style="letter-spacing: 0.15em;">Our Mission</span>
            <h2 class="th-serif mb-4">Crafting a New Standard of Luxury</h2>
            <p class="text-secondary mb-3" style="line-height: 1.9;">
                Founded in 2020, The Hanger was born from a simple belief — that truly exceptional clothing should be both beautiful and responsible. We work only with certified artisans, sustainable fabric mills, and ethical supply chains to bring you garments built to last.
            </p>
            <p class="text-secondary mb-4" style="line-height: 1.9;">
                Every piece in our collection is designed with a philosophy of "less but better" — fewer, more meaningful items that become the backbone of a timeless wardrobe.
            </p>
            <div class="row g-3">
                <div class="col-4 text-center border-end border-dark border-opacity-25">
                    <div class="th-serif display-5 fw-bold">6K+</div>
                    <small class="text-muted text-uppercase" style="letter-spacing: 0.1em;">Happy Customers</small>
                </div>
                <div class="col-4 text-center border-end border-dark border-opacity-25">
                    <div class="th-serif display-5 fw-bold">1K+</div>
                    <small class="text-muted text-uppercase" style="letter-spacing: 0.1em;">Curated Products</small>
                </div>
                <div class="col-4 text-center">
                    <div class="th-serif display-5 fw-bold">40+</div>
                    <small class="text-muted text-uppercase" style="letter-spacing: 0.1em;">Partner Brands</small>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="border border-dark p-5 text-center" style="min-height: 380px; display: flex; align-items: center; justify-content: center; background: var(--th-gray-bg);">
                <div>
                    <i class="fa-solid fa-shirt text-dark mb-4" style="font-size: 5rem; opacity: 0.15;"></i>
                    <h4 class="th-serif">Modern Classic Luxury Apparel</h4>
                    <p class="text-muted small mb-0">Est. 2020 — Crafted with Purpose</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Values Grid --}}
    <div class="text-center mb-5">
        <span class="text-uppercase small fw-bold text-muted d-block mb-2" style="letter-spacing: 0.15em;">What We Stand For</span>
        <h2 class="th-serif">Our Core Values</h2>
    </div>
    <div class="row g-4 mb-6" style="margin-bottom: 80px;">
        <div class="col-md-3 col-sm-6">
            <div class="text-center p-4 border border-dark border-opacity-10 h-100" style="transition: all 0.3s;">
                <i class="fa-solid fa-seedling text-dark mb-3" style="font-size: 2.5rem;"></i>
                <h5 class="th-serif mb-2">Sustainability</h5>
                <p class="small text-secondary mb-0">We partner with mills certified for organic, low-impact dyeing and responsible water usage.</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="text-center p-4 border border-dark border-opacity-10 h-100">
                <i class="fa-solid fa-gem text-dark mb-3" style="font-size: 2.5rem;"></i>
                <h5 class="th-serif mb-2">Quality</h5>
                <p class="small text-secondary mb-0">Each garment undergoes rigorous quality checks — only pieces meeting our exacting standards reach you.</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="text-center p-4 border border-dark border-opacity-10 h-100">
                <i class="fa-solid fa-handshake text-dark mb-3" style="font-size: 2.5rem;"></i>
                <h5 class="th-serif mb-2">Transparency</h5>
                <p class="small text-secondary mb-0">We believe you have the right to know exactly where your clothes come from and who made them.</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="text-center p-4 border border-dark border-opacity-10 h-100">
                <i class="fa-solid fa-infinity text-dark mb-3" style="font-size: 2.5rem;"></i>
                <h5 class="th-serif mb-2">Timelessness</h5>
                <p class="small text-secondary mb-0">We design against fast fashion — our pieces are classic, versatile, and built to outlast any trend.</p>
            </div>
        </div>
    </div>

    {{-- CTA --}}
    <div class="text-center py-5 border-top border-dark border-opacity-10">
        <h3 class="th-serif mb-3">Ready to Explore Our Collection?</h3>
        <p class="text-secondary mb-4">Browse our curated selection of timeless apparel and accessories.</p>
        <a href="{{ route('shop.index') }}" class="btn-th-solid px-5 py-3">Shop Now</a>
        <a href="{{ route('pages.contact') }}" class="btn-th-outline px-4 py-3 ms-3">Get In Touch</a>
    </div>
</div>

@endsection

@extends('frontend.layouts.master')
@section('title', 'Help & FAQs - Support Center')
@section('content')

{{-- Page Hero --}}
<div style="background-color: var(--th-gray-bg); border-bottom: 1px solid var(--th-gray-border); padding: 50px 0 60px;">
    <div class="container">
        <div class="mb-4 d-flex justify-content-center">
            @include('frontend.layouts.breadcrumbs', [
                'items' => [
                    'Help & FAQs' => null,
                ]
            ])
        </div>
        <div class="text-center">
            <span class="text-uppercase small fw-bold text-muted d-block mb-2" style="letter-spacing: 0.2em;">Help & Support Center</span>
            <h1 class="th-serif display-4 mb-3">How can we help you?</h1>
        <p class="lead text-secondary mx-auto mb-4" style="max-width: 580px; font-size: 1.05rem;">
            Find instant answers to frequently asked questions about orders, shipping, returns, and support.
        </p>

        {{-- Live FAQ Search Input --}}
        <div class="mx-auto position-relative" style="max-width: 540px;">
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-end-0 rounded-0 px-3 text-muted"><i class="fa fa-magnifying-glass"></i></span>
                <input type="text" id="faqSearchInput" class="form-control rounded-0 border-start-0 py-3" placeholder="Search questions, keywords (e.g. shipping, returns, upi)..." style="font-size: 0.9rem;" onkeyup="filterFaqs()">
                <button type="button" id="faqClearBtn" class="btn bg-white border-start-0 text-muted rounded-0 d-none" onclick="clearFaqSearch()"><i class="fa fa-xmark"></i></button>
            </div>
            <div id="faqSearchResultCount" class="small text-muted mt-2 d-none"></div>
        </div>
    </div>
</div>

{{-- Quick Category Jump Cards --}}
<div class="container pt-5">
    <div class="row g-3 justify-content-center mb-5">
        <div class="col-6 col-md-3">
            <a href="#sectionOrders" class="card border border-dark border-opacity-10 text-center p-3 text-decoration-none text-dark h-100 transition-all hover-shadow bg-white">
                <i class="fa fa-credit-card fs-4 text-dark mb-2"></i>
                <div class="fw-semibold small">Orders & Payment</div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="#sectionShipping" class="card border border-dark border-opacity-10 text-center p-3 text-decoration-none text-dark h-100 transition-all hover-shadow bg-white">
                <i class="fa fa-truck-fast fs-4 text-dark mb-2"></i>
                <div class="fw-semibold small">Shipping & Delivery</div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="#sectionReturns" class="card border border-dark border-opacity-10 text-center p-3 text-decoration-none text-dark h-100 transition-all hover-shadow bg-white">
                <i class="fa fa-arrow-rotate-left fs-4 text-dark mb-2"></i>
                <div class="fw-semibold small">Returns & Exchanges</div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="#sectionAccount" class="card border border-dark border-opacity-10 text-center p-3 text-decoration-none text-dark h-100 transition-all hover-shadow bg-white">
                <i class="fa fa-user-shield fs-4 text-dark mb-2"></i>
                <div class="fw-semibold small">Account & Security</div>
            </a>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- Expand / Collapse Controls --}}
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <span class="small text-muted text-uppercase fw-bold" style="letter-spacing: 0.05em;">Browse FAQs</span>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-link text-dark text-decoration-none p-0 small fw-semibold" onclick="toggleAllFaqs(true)">Expand All</button>
                    <span class="text-muted small">&bull;</span>
                    <button type="button" class="btn btn-sm btn-link text-muted text-decoration-none p-0 small" onclick="toggleAllFaqs(false)">Collapse All</button>
                </div>
            </div>

            {{-- 1. Orders & Payments --}}
            <div class="faq-group mb-5" id="sectionOrders">
                <h4 class="th-serif mb-3 pb-2 border-bottom border-dark border-opacity-10 d-flex align-items-center gap-2">
                    <i class="fa fa-credit-card fs-5"></i> Orders & Payments
                </h4>
                <div class="accordion" id="accordionOrders">
                    <div class="accordion-item faq-item border-0 border-bottom border-dark border-opacity-10 rounded-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-0 bg-white fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                What payment methods do you accept?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#accordionOrders">
                            <div class="accordion-body text-secondary" style="line-height: 1.8;">
                                We accept <strong>UPI QR payments</strong> (instant scan & pay with zero fees), <strong>Credit/Debit Cards via Stripe</strong>, and <strong>Cash on Delivery (COD)</strong> for eligible pin codes. All online transactions are secured with industry-standard SSL encryption.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item faq-item border-0 border-bottom border-dark border-opacity-10 rounded-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-0 bg-white fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Can I cancel or modify my order after placing it?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordionOrders">
                            <div class="accordion-body text-secondary" style="line-height: 1.8;">
                                Orders can be cancelled within <strong>2 hours</strong> of placement, provided they have not yet entered dispatch. To request a cancellation or change, please contact our support team immediately with your order number.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item faq-item border-0 border-bottom border-dark border-opacity-10 rounded-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-0 bg-white fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                How do I apply a discount coupon code?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordionOrders">
                            <div class="accordion-body text-secondary" style="line-height: 1.8;">
                                Add your favorite items to the shopping bag and proceed to the cart page. Enter your promo code into the <strong>"Apply Coupon"</strong> field and click Apply. The discount will automatically recalculate your total before checkout.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item faq-item border-0 border-bottom border-dark border-opacity-10 rounded-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-0 bg-white fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Is my payment transaction secure?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accordionOrders">
                            <div class="accordion-body text-secondary" style="line-height: 1.8;">
                                Absolutely. We do not store any card numbers on our servers. Card transactions are processed directly through <strong>Stripe's PCI-DSS Level 1 compliant</strong> gateway, while UPI payments use direct banking infrastructure.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. Shipping & Delivery --}}
            <div class="faq-group mb-5" id="sectionShipping">
                <h4 class="th-serif mb-3 pb-2 border-bottom border-dark border-opacity-10 d-flex align-items-center gap-2">
                    <i class="fa fa-truck-fast fs-5"></i> Shipping & Delivery
                </h4>
                <div class="accordion" id="accordionShipping">
                    <div class="accordion-item faq-item border-0 border-bottom border-dark border-opacity-10 rounded-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-0 bg-white fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                How long does delivery take?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#accordionShipping">
                            <div class="accordion-body text-secondary" style="line-height: 1.8;">
                                Standard shipping takes <strong>3–5 business days</strong> for metro cities and <strong>5–7 business days</strong> for other destinations. You will receive real-time tracking updates via email once dispatched.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item faq-item border-0 border-bottom border-dark border-opacity-10 rounded-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-0 bg-white fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                Do you offer free shipping?
                            </button>
                        </h2>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#accordionShipping">
                            <div class="accordion-body text-secondary" style="line-height: 1.8;">
                                Yes! We offer <strong>free express shipping</strong> on all orders above ₹500. For orders under ₹500, a small shipping fee is calculated at checkout.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item faq-item border-0 border-bottom border-dark border-opacity-10 rounded-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-0 bg-white fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                                How can I track my package?
                            </button>
                        </h2>
                        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#accordionShipping">
                            <div class="accordion-body text-secondary" style="line-height: 1.8;">
                                You can track your order at any time by navigating to <a href="{{ route('customer.orders') }}" class="text-dark fw-bold">My Orders</a> in your account dashboard, or by clicking the tracking link in your order confirmation email.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. Returns & Exchanges --}}
            <div class="faq-group mb-5" id="sectionReturns">
                <h4 class="th-serif mb-3 pb-2 border-bottom border-dark border-opacity-10 d-flex align-items-center gap-2">
                    <i class="fa fa-arrow-rotate-left fs-5"></i> Returns & Exchanges
                </h4>
                <div class="accordion" id="accordionReturns">
                    <div class="accordion-item faq-item border-0 border-bottom border-dark border-opacity-10 rounded-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-0 bg-white fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
                                What is your return and refund policy?
                            </button>
                        </h2>
                        <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#accordionReturns">
                            <div class="accordion-body text-secondary" style="line-height: 1.8;">
                                We offer a <strong>14-day hassle-free return policy</strong> from the date of delivery. Items must be unused, unwashed, with all original tags and packaging intact. Refunds are credited to your original payment method within 5–7 working days after inspection.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item faq-item border-0 border-bottom border-dark border-opacity-10 rounded-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-0 bg-white fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq9">
                                How do I initiate a return or exchange?
                            </button>
                        </h2>
                        <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#accordionReturns">
                            <div class="accordion-body text-secondary" style="line-height: 1.8;">
                                Simply reach out to our team via our <a href="{{ route('pages.contact') }}" class="text-dark fw-bold">Contact Support</a> page or email with your Order ID and reason for return. We will schedule a courier doorstep pickup for you.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4. Account & Security --}}
            <div class="faq-group mb-5" id="sectionAccount">
                <h4 class="th-serif mb-3 pb-2 border-bottom border-dark border-opacity-10 d-flex align-items-center gap-2">
                    <i class="fa fa-user-shield fs-5"></i> Account & Profile
                </h4>
                <div class="accordion" id="accordionAccount">
                    <div class="accordion-item faq-item border-0 border-bottom border-dark border-opacity-10 rounded-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-0 bg-white fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq10">
                                Can I checkout without creating an account?
                            </button>
                        </h2>
                        <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#accordionAccount">
                            <div class="accordion-body text-secondary" style="line-height: 1.8;">
                                Yes, guest checkout is supported. However, creating an account unlocks convenient features like order history, saved wishlist items, and one-click repeat ordering.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item faq-item border-0 border-bottom border-dark border-opacity-10 rounded-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed rounded-0 bg-white fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq11">
                                Can I sign in with Google or GitHub?
                            </button>
                        </h2>
                        <div id="faq11" class="accordion-collapse collapse" data-bs-parent="#accordionAccount">
                            <div class="accordion-body text-secondary" style="line-height: 1.8;">
                                Yes, we support instant 1-click authentication via <strong>Google</strong> and <strong>GitHub</strong> for secure, fast login.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- No Search Results State --}}
            <div id="faqNoResults" class="text-center py-5 d-none">
                <i class="fa-solid fa-circle-question fs-1 text-muted mb-3 d-block"></i>
                <h5 class="th-serif">No matching answers found</h5>
                <p class="text-secondary small mb-3">Try searching with different keywords or contact our support team directly.</p>
                <button type="button" class="btn btn-outline-dark btn-sm rounded-0 px-4" onclick="clearFaqSearch()">View All FAQs</button>
            </div>

            {{-- Integrated Help & Support Channels Box --}}
            <div class="p-4 p-md-5 border border-dark border-opacity-10 mt-5" style="background: var(--th-gray-bg);">
                <div class="row align-items-center g-4">
                    <div class="col-md-7">
                        <span class="text-uppercase small fw-bold text-muted d-block mb-1" style="letter-spacing: 0.1em;">Customer Concierge</span>
                        <h4 class="th-serif mb-2">Still need help?</h4>
                        <p class="text-secondary small mb-3">Our dedicated customer support team is ready to assist you Monday through Saturday.</p>
                        <div class="d-flex flex-column gap-2 small text-muted">
                            <div><i class="fa fa-envelope me-2 text-dark"></i> {{ \App\Models\SiteSetting::get('site_email', 'concierge@thehanger.com') }}</div>
                            <div><i class="fa fa-phone me-2 text-dark"></i> {{ \App\Models\SiteSetting::get('site_phone', '+1 800 555-0199') }} (9:00 AM – 6:00 PM IST)</div>
                        </div>
                    </div>
                    <div class="col-md-5 text-md-end">
                        <a href="{{ route('pages.contact') }}" class="btn-th-solid w-100 text-center py-3 mb-2 d-inline-block">
                            <i class="fa fa-headset me-2"></i> Contact Support
                        </a>
                        <a href="{{ route('pages.shipping') }}" class="small text-dark text-decoration-underline d-block text-center mt-1">Shipping & Return Policies</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Live Interactive FAQ Filter
    function filterFaqs() {
        const query = document.getElementById('faqSearchInput').value.toLowerCase().trim();
        const clearBtn = document.getElementById('faqClearBtn');
        const countEl = document.getElementById('faqSearchResultCount');
        const noResults = document.getElementById('faqNoResults');
        const groups = document.querySelectorAll('.faq-group');
        const items = document.querySelectorAll('.faq-item');

        if (query.length > 0) {
            clearBtn.classList.remove('d-none');
        } else {
            clearBtn.classList.add('d-none');
        }

        let matchCount = 0;

        items.forEach(item => {
            const question = item.querySelector('.accordion-button').innerText.toLowerCase();
            const answer = item.querySelector('.accordion-body').innerText.toLowerCase();
            const collapseEl = item.querySelector('.accordion-collapse');

            if (question.includes(query) || answer.includes(query)) {
                item.style.display = '';
                matchCount++;
                if (query.length >= 2) {
                    const bsCollapse = bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false });
                    bsCollapse.show();
                }
            } else {
                item.style.display = 'none';
            }
        });

        // Hide empty groups
        groups.forEach(group => {
            const visibleItems = group.querySelectorAll('.faq-item:not([style*="display: none"])');
            group.style.display = visibleItems.length > 0 ? '' : 'none';
        });

        if (query.length > 0) {
            countEl.classList.remove('d-none');
            countEl.innerText = `Found ${matchCount} result${matchCount === 1 ? '' : 's'} for "${query}"`;
            noResults.classList.toggle('d-none', matchCount > 0);
        } else {
            countEl.classList.add('d-none');
            noResults.classList.add('d-none');
        }
    }

    function clearFaqSearch() {
        document.getElementById('faqSearchInput').value = '';
        filterFaqs();
        toggleAllFaqs(false);
    }

    function toggleAllFaqs(expand) {
        document.querySelectorAll('.faq-item .accordion-collapse').forEach(collapseEl => {
            const bsCollapse = bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false });
            if (expand) {
                bsCollapse.show();
            } else {
                bsCollapse.hide();
            }
        });
    }
</script>
@endsection

@extends('frontend.layouts.master')
@section('title', 'Terms & Conditions')
@section('content')

<div style="background-color: var(--th-gray-bg); border-bottom: 1px solid var(--th-gray-border); padding: 50px 0 60px;">
    <div class="container">
        <div class="mb-4 d-flex justify-content-center">
            @include('frontend.layouts.breadcrumbs', [
                'items' => [
                    'Legal' => null,
                    'Terms & Conditions' => null,
                ]
            ])
        </div>
        <div class="text-center">
            <span class="text-uppercase small fw-bold text-muted d-block mb-2" style="letter-spacing: 0.2em;">Legal</span>
            <h1 class="th-serif display-4 mb-3">Terms & Conditions</h1>
            <p class="text-muted small">Last updated: {{ date('F d, Y') }}</p>
        </div>
    </div>
</div>

<div class="container" style="padding-top: 80px; padding-bottom: 80px;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="prose" style="line-height: 1.9; color: #444;">

                <p class="lead text-secondary mb-5">Please read these Terms and Conditions carefully before using {{ \App\Models\SiteSetting::get('site_name', 'The Hanger') }}. By accessing or using our website, you agree to be bound by these terms.</p>

                <h4 class="th-serif mb-3">1. Acceptance of Terms</h4>
                <p>By accessing and using this website, you accept and agree to be bound by these Terms and Conditions and our Privacy Policy. If you do not agree to these terms, please do not use our website.</p>

                <h4 class="th-serif mb-3 mt-5">2. Use of the Website</h4>
                <p>You agree to use this website only for lawful purposes and in a way that does not infringe the rights of others or restrict or inhibit their use and enjoyment of this website. You must not misuse our website by introducing viruses or other malicious code, or attempt to gain unauthorized access to any part of our website.</p>

                <h4 class="th-serif mb-3 mt-5">3. Account Registration</h4>
                <p>To access certain features of our website, you may need to create an account. You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account. You must provide accurate, current, and complete information during registration.</p>

                <h4 class="th-serif mb-3 mt-5">4. Products and Pricing</h4>
                <p>We reserve the right to modify product descriptions, pricing, and availability at any time without notice. All prices are displayed in the site currency and are inclusive of applicable taxes unless stated otherwise. We make every effort to ensure accurate pricing, but in the event of an error, we reserve the right to cancel any orders placed at the incorrect price.</p>

                <h4 class="th-serif mb-3 mt-5">5. Orders and Payment</h4>
                <p>By placing an order, you make an offer to purchase the product(s) subject to these terms. We reserve the right to refuse or cancel any order for any reason, including availability, errors in pricing, or suspicion of fraud. Payment must be completed before order fulfillment. We accept UPI QR, credit/debit cards, and Cash on Delivery where available.</p>

                <h4 class="th-serif mb-3 mt-5">6. Shipping and Delivery</h4>
                <p>Delivery timeframes are estimates only and not guaranteed. Risk of loss and title for products pass to you upon delivery. We are not responsible for delays caused by carriers, customs, or events beyond our control. Please refer to our <a href="{{ route('pages.shipping') }}">Shipping Policy</a> for full details.</p>

                <h4 class="th-serif mb-3 mt-5">7. Returns and Refunds</h4>
                <p>Our return and exchange policy allows returns within 14 days of delivery for unused, unwashed items in original packaging. Sale items and custom orders are non-returnable. Refunds will be processed within 5–7 business days of receiving the returned item. Please contact us via our <a href="{{ route('pages.contact') }}">Contact page</a> to initiate a return.</p>

                <h4 class="th-serif mb-3 mt-5">8. Intellectual Property</h4>
                <p>All content on this website, including text, images, logos, graphics, and software, is the property of {{ \App\Models\SiteSetting::get('site_name', 'The Hanger') }} and is protected by applicable copyright and trademark laws. You may not reproduce, distribute, or use any content without our prior written consent.</p>

                <h4 class="th-serif mb-3 mt-5">9. Limitation of Liability</h4>
                <p>To the maximum extent permitted by law, {{ \App\Models\SiteSetting::get('site_name', 'The Hanger') }} shall not be liable for any indirect, incidental, special, or consequential damages arising out of or in connection with your use of this website or products purchased from us.</p>

                <h4 class="th-serif mb-3 mt-5">10. Governing Law</h4>
                <p>These Terms and Conditions are governed by and construed in accordance with applicable local laws. Any disputes arising under these terms shall be subject to the exclusive jurisdiction of the courts in our registered jurisdiction.</p>

                <h4 class="th-serif mb-3 mt-5">11. Changes to Terms</h4>
                <p>We reserve the right to modify these Terms and Conditions at any time. Changes will be effective immediately upon posting to the website. Your continued use of the website after any changes constitutes your acceptance of the new terms.</p>

                <h4 class="th-serif mb-3 mt-5">12. Contact Information</h4>
                <p>If you have any questions about these Terms, please contact us at <a href="mailto:{{ \App\Models\SiteSetting::get('site_email', 'hello@thehanger.com') }}">{{ \App\Models\SiteSetting::get('site_email', 'hello@thehanger.com') }}</a> or visit our <a href="{{ route('pages.contact') }}">Contact page</a>.</p>

            </div>
        </div>
    </div>
</div>

@endsection

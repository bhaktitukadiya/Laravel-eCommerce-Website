@extends('frontend.layouts.master')
@section('title', 'Privacy Policy')
@section('content')

<div style="background-color: var(--th-gray-bg); border-bottom: 1px solid var(--th-gray-border); padding: 50px 0 60px;">
    <div class="container">
        <div class="mb-4 d-flex justify-content-center">
            @include('frontend.layouts.breadcrumbs', [
                'items' => [
                    'Legal' => null,
                    'Privacy Policy' => null,
                ]
            ])
        </div>
        <div class="text-center">
            <span class="text-uppercase small fw-bold text-muted d-block mb-2" style="letter-spacing: 0.2em;">Trust & Transparency</span>
            <h1 class="th-serif display-4 mb-3">Privacy Policy</h1>
            <p class="text-muted small">Last updated: {{ date('F d, Y') }}</p>
        </div>
    </div>
</div>

<div class="container" style="padding-top: 80px; padding-bottom: 80px;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="prose" style="line-height: 1.9; color: #444;">
                <p class="lead text-secondary mb-5">At {{ \App\Models\SiteSetting::get('site_name', 'The Hanger') }}, we value and respect your privacy. This Privacy Policy describes how your personal information is collected, used, and shared when you visit or make a purchase from our store.</p>

                <h4 class="th-serif mb-3">1. Information We Collect</h4>
                <p>When you visit the site, we automatically collect certain device information, including web browser, IP address, time zone, and cookies installed on your device. Additionally, as you browse, we collect information about the web pages or products that you view. When you make a purchase or attempt to make a purchase, we collect details including your name, billing address, shipping address, email address, and phone number.</p>

                <h4 class="th-serif mb-3 mt-5">2. How We Use Your Information</h4>
                <p>We use the order information that we collect generally to fulfill any orders placed through the site (including processing your payment information, arranging for shipping, and providing you with invoices and/or order confirmations). Additionally, we use this information to communicate with you, screen our orders for potential risk or fraud, and provide you with information or advertising relating to our products or services according to your preferences.</p>

                <h4 class="th-serif mb-3 mt-5">3. Sharing Your Personal Information</h4>
                <p>We share your personal information with third parties to help us use your personal information, as described above. For example, we use Stripe for payment processing and trusted third-party courier services for shipping fulfillment. Finally, we may also share your personal information to comply with applicable laws and regulations.</p>

                <h4 class="th-serif mb-3 mt-5">4. Data Retention & Security</h4>
                <p>When you place an order through the site, we will maintain your order information for our records unless and until you ask us to delete this information. We implement appropriate technical and organizational measures to protect personal data from unauthorized access, loss, or misuse.</p>

                <h4 class="th-serif mb-3 mt-5">5. Contact Us</h4>
                <p>For more information about our privacy practices, if you have questions, or if you would like to make a complaint, please contact us by e-mail at <a href="mailto:{{ \App\Models\SiteSetting::get('site_email', 'hello@thehanger.com') }}">{{ \App\Models\SiteSetting::get('site_email', 'hello@thehanger.com') }}</a>.</p>
            </div>
        </div>
    </div>
</div>
@endsection

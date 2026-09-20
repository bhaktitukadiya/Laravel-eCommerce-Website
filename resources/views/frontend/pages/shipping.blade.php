@extends('frontend.layouts.master')
@section('title', 'Shipping Policy')
@section('content')

<div style="background-color: var(--th-gray-bg); border-bottom: 1px solid var(--th-gray-border); padding: 50px 0 60px;">
    <div class="container">
        <div class="mb-4 d-flex justify-content-center">
            @include('frontend.layouts.breadcrumbs', [
                'items' => [
                    'Customer Care' => route('pages.faq'),
                    'Shipping Policy' => null,
                ]
            ])
        </div>
        <div class="text-center">
            <span class="text-uppercase small fw-bold text-muted d-block mb-2" style="letter-spacing: 0.2em;">Logistics & Care</span>
            <h1 class="th-serif display-4 mb-3">Shipping & Delivery Policy</h1>
            <p class="text-muted small">Last updated: {{ date('F d, Y') }}</p>
        </div>
    </div>
</div>

<div class="container" style="padding-top: 80px; padding-bottom: 80px;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="prose" style="line-height: 1.9; color: #444;">
                <h4 class="th-serif mb-3">1. Order Processing Time</h4>
                <p>All orders are processed within 1–2 business days (excluding weekends and holidays) after receiving your order confirmation email. You will receive another notification when your order has shipped.</p>

                <h4 class="th-serif mb-3 mt-5">2. Shipping Rates & Delivery Estimates</h4>
                <p>Shipping charges for your order will be calculated and displayed at checkout. Standard shipping delivers within 3–7 business days, while express shipping delivers in 1–3 business days.</p>
                <div class="table-responsive my-4">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Shipping Option</th>
                                <th>Estimated Delivery</th>
                                <th>Cost</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Standard Ground</td>
                                <td>3–7 business days</td>
                                <td>Free for orders over threshold / ₹15 flat</td>
                            </tr>
                            <tr>
                                <td>Express Priority</td>
                                <td>1–3 business days</td>
                                <td>Calculated at checkout</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h4 class="th-serif mb-3 mt-5">3. Shipment Tracking</h4>
                <p>When your order has shipped, you will receive an email notification from us which will include a tracking number you can use to check its status. Please allow 48 hours for the tracking information to become available.</p>

                <h4 class="th-serif mb-3 mt-5">4. Damages & Issues</h4>
                <p>If you received your order damaged, please contact the shipment carrier or our support team directly to file a claim. Please save all packaging material and damaged goods before filing a claim.</p>
            </div>
        </div>
    </div>
</div>
@endsection

<footer class="ajio-footer">
    <div class="container">
        <div class="row g-4 mb-4">
            <!-- Col 1: Store Brand Info -->
            <div class="col-lg-4 col-md-6">
                <h5 class="fw-bold text-white mb-3 text-uppercase">{{ \App\Models\SiteSetting::get('site_name', 'ecommerce') }}</h5>
                <p class="small text-slate-300 mb-3">
                    Discover India's ultimate fashion and lifestyle destination. Shop top international brands, trendy clothing, footwear, and accessories with free delivery and zero-fee UPI QR payments.
                </p>
                <div class="d-flex gap-3 fs-5">
                    @if($fb = \App\Models\SiteSetting::get('facebook_url'))
                        <a href="{{ $fb }}" target="_blank" class="text-white"><i class="fab fa-facebook-f"></i></a>
                    @endif
                    @if($tw = \App\Models\SiteSetting::get('twitter_url'))
                        <a href="{{ $tw }}" target="_blank" class="text-white"><i class="fab fa-x-twitter"></i></a>
                    @endif
                    @if($ig = \App\Models\SiteSetting::get('instagram_url'))
                        <a href="{{ $ig }}" target="_blank" class="text-white"><i class="fab fa-instagram"></i></a>
                    @endif
                    @if($li = \App\Models\SiteSetting::get('linkedin_url'))
                        <a href="{{ $li }}" target="_blank" class="text-white"><i class="fab fa-linkedin-in"></i></a>
                    @endif
                    @if($yt = \App\Models\SiteSetting::get('youtube_url'))
                        <a href="{{ $yt }}" target="_blank" class="text-white"><i class="fab fa-youtube"></i></a>
                    @endif
                </div>
            </div>

            <!-- Col 2: Quick Shop Categories -->
            <div class="col-lg-3 col-md-6">
                <h6>Shop By Category</h6>
                @foreach(\App\Models\Category::where('status', true)->take(5)->get() as $cat)
                    <a href="{{ route('shop.index', ['category' => $cat->id]) }}">{{ $cat->name }}</a>
                @endforeach
            </div>

            <!-- Col 3: Customer Care -->
            <div class="col-lg-2 col-md-6">
                <h6>Customer Care</h6>
                <a href="#">Track Order</a>
                <a href="#">Returns & Exchanges</a>
                <a href="#">Shipping Policy</a>
                <a href="#">Terms & Conditions</a>
                <a href="#">Privacy Policy</a>
            </div>

            <!-- Col 4: Contact & Payment Badges -->
            <div class="col-lg-3 col-md-6">
                <h6>Contact Us</h6>
                <div class="small mb-2"><i class="fa fa-envelope me-2 text-warning"></i> {{ \App\Models\SiteSetting::get('site_email', 'support@example.com') }}</div>
                <div class="small mb-3"><i class="fa fa-phone me-2 text-warning"></i> {{ \App\Models\SiteSetting::get('site_phone', '+1 800 123 4567') }}</div>
                
                <h6>Accepted Payments</h6>
                <div class="d-flex gap-2 flex-wrap text-dark">
                    <span class="badge bg-light p-2 border"><i class="fa fa-qrcode text-success me-1"></i> Free UPI QR</span>
                    <span class="badge bg-light p-2 border"><i class="fa fa-hand-holding-dollar text-primary me-1"></i> Cash on Delivery</span>
                    <span class="badge bg-light p-2 border"><i class="fa fa-credit-card text-info me-1"></i> Credit / Debit</span>
                </div>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small">
            <div>
                <strong class="text-white">{{ \App\Models\SiteSetting::get('site_name', 'ecommerce') }}</strong> {{ \App\Models\SiteSetting::get('footer_text', '© ' . date('Y') . ' All rights reserved.') }}
            </div>
            <div class="mt-2 mt-md-0 text-muted">
                Designed & Built with Laravel & CoreUI 5
            </div>
        </div>
    </div>
</footer>

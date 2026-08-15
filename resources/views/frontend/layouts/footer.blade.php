<footer class="th-footer">
    <div class="container">
        <!-- Newsletter Signup Row on Footer -->
        <div class="row align-items-center mb-5 pb-5 border-bottom border-dark border-opacity-50 g-4">
            <div class="col-lg-6">
                <span class="text-uppercase small fw-bold text-white-50 d-block mb-1" style="letter-spacing: 0.15em;">Stay In Touch</span>
                <h3 class="th-serif text-white mb-2">Subscribe to our newsletter</h3>
                <p class="small text-white-50 mb-0">Get 10% off your first order plus exclusive early access to new releases.</p>
            </div>
            <div class="col-lg-6">
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <input type="email" name="email" class="form-control rounded-0 bg-dark text-white border-secondary" placeholder="Enter your email address..." required style="font-size: 0.85rem; padding: 12px 16px;">
                    <button type="submit" class="btn btn-light rounded-0 text-uppercase fw-bold px-4" style="letter-spacing: 0.1em; font-size: 0.75rem; white-space: nowrap;">Subscribe</button>
                </form>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <!-- Col 1: Store Brand Info -->
            <div class="col-lg-4 col-md-6">
                <h6 class="text-white">{{ \App\Models\SiteSetting::get('site_name', 'The Hanger') }}</h6>
                <p class="small mb-4" style="line-height: 1.7; color: #a3a3a3;">
                    A modern classic e-commerce experience offering thoughtfully curated apparel, footwear, and timeless accessories. High craftsmanship, sustainable production, and worldwide express delivery.
                </p>
                <div class="d-flex gap-3 fs-5">
                    @if($fb = \App\Models\SiteSetting::get('facebook_url'))
                        <a href="{{ $fb }}" target="_blank" title="Facebook"><i class="fab fa-facebook-f text-white-50"></i></a>
                    @endif
                    @if($tw = \App\Models\SiteSetting::get('twitter_url'))
                        <a href="{{ $tw }}" target="_blank" title="Twitter"><i class="fab fa-x-twitter text-white-50"></i></a>
                    @endif
                    @if($ig = \App\Models\SiteSetting::get('instagram_url'))
                        <a href="{{ $ig }}" target="_blank" title="Instagram"><i class="fab fa-instagram text-white-50"></i></a>
                    @endif
                    @if($li = \App\Models\SiteSetting::get('linkedin_url'))
                        <a href="{{ $li }}" target="_blank" title="LinkedIn"><i class="fab fa-linkedin-in text-white-50"></i></a>
                    @endif
                </div>
            </div>

            <!-- Col 2: Quick Shop Categories -->
            <div class="col-lg-3 col-md-6">
                <h6>Shop Departments</h6>
                @foreach(\App\Models\Category::where('status', true)->take(6)->get() as $cat)
                    <a href="{{ route('shop.index', ['category' => $cat->id]) }}">{{ $cat->name }}</a>
                @endforeach
            </div>

            <!-- Col 3: Customer Care -->
            <div class="col-lg-2 col-md-6">
                <h6>Customer Care</h6>
                <a href="{{ route('customer.orders') }}">Track My Order</a>
                <a href="#">Returns & Exchanges</a>
                <a href="#">Shipping Policy</a>
                <a href="#">Privacy & Terms</a>
                <a href="{{ route('wishlist.index') }}">My Wishlist</a>
            </div>

            <!-- Col 4: Contact & Payments -->
            <div class="col-lg-3 col-md-6">
                <h6>Contact & Support</h6>
                <div class="small mb-2 text-white-50"><i class="fa fa-envelope me-2"></i> {{ \App\Models\SiteSetting::get('site_email', 'concierge@thehanger.com') }}</div>
                <div class="small mb-4 text-white-50"><i class="fa fa-phone me-2"></i> {{ \App\Models\SiteSetting::get('site_phone', '+1 800 555-0199') }}</div>
                
                <h6>Guaranteed Safe Checkout</h6>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="badge bg-dark border border-secondary p-2 text-white-50"><i class="fa fa-qrcode me-1 text-success"></i> UPI QR</span>
                    <span class="badge bg-dark border border-secondary p-2 text-white-50"><i class="fa fa-credit-card me-1 text-info"></i> Stripe</span>
                    <span class="badge bg-dark border border-secondary p-2 text-white-50"><i class="fa fa-truck me-1 text-warning"></i> COD</span>
                </div>
            </div>
        </div>

        <hr style="border-color: #262626; margin: 40px 0;">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-white-50">
            <div>
                <strong>{{ \App\Models\SiteSetting::get('site_name', 'The Hanger') }}</strong> &copy; {{ date('Y') }}. All rights reserved.
            </div>
            <div class="mt-2 mt-md-0">
                Powered by The Hanger Modern Classic Template.
            </div>
        </div>
    </div>
</footer>

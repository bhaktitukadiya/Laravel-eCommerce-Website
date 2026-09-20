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
                <form id="footerNewsletterForm" action="{{ route('newsletter.subscribe') }}" method="POST" class="d-flex gap-2" onsubmit="handleNewsletterSubscribe(event)">
                    @csrf
                    <input type="email" name="email" id="footerNewsletterEmail" class="form-control rounded-0 bg-dark text-white border-secondary" placeholder="Enter your email address..." required style="font-size: 0.85rem; padding: 12px 16px;">
                    <button type="submit" id="footerNewsletterBtn" class="btn btn-light rounded-0 text-uppercase fw-bold px-4" style="letter-spacing: 0.1em; font-size: 0.75rem; white-space: nowrap;">
                        <span class="btn-text">Subscribe</span>
                        <span class="btn-spinner d-none"><i class="fa fa-spinner fa-spin"></i></span>
                    </button>
                </form>
                <div id="footerNewsletterAlert" class="mt-2 small" style="display: none;"></div>
            </div>
        </div>

        <script>
        function handleNewsletterSubscribe(e) {
            e.preventDefault();
            const form = document.getElementById('footerNewsletterForm');
            const emailInput = document.getElementById('footerNewsletterEmail');
            const btn = document.getElementById('footerNewsletterBtn');
            const btnText = btn.querySelector('.btn-text');
            const btnSpinner = btn.querySelector('.btn-spinner');
            const alertBox = document.getElementById('footerNewsletterAlert');
            const email = emailInput.value.trim();

            if (!email) return;

            // Loading UI state
            btn.disabled = true;
            btnText.classList.add('d-none');
            btnSpinner.classList.remove('d-none');
            alertBox.style.display = 'none';
            alertBox.className = 'mt-2 small';

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ email: email })
            })
            .then(res => res.json().then(data => ({ status: res.status, data: data })))
            .then(({ status, data }) => {
                btn.disabled = false;
                btnText.classList.remove('d-none');
                btnSpinner.classList.add('d-none');

                if (data.status === 'success' || status === 200) {
                    alertBox.className = 'mt-2 small alert alert-success py-2 px-3 rounded-0 text-success border-success bg-success-subtle d-flex align-items-center gap-2';
                    alertBox.innerHTML = '<i class="fa-solid fa-circle-check"></i> ' + (data.message || 'Thank you for subscribing!');
                    alertBox.style.display = 'flex';
                    emailInput.value = '';
                    if (typeof showToast === 'function') {
                        showToast('success', data.message || 'Thank you for subscribing!');
                    }
                } else if (data.status === 'info') {
                    alertBox.className = 'mt-2 small alert alert-warning py-2 px-3 rounded-0 text-warning border-warning bg-warning-subtle d-flex align-items-center gap-2';
                    alertBox.innerHTML = '<i class="fa-solid fa-circle-info"></i> ' + data.message;
                    alertBox.style.display = 'flex';
                    if (typeof showToast === 'function') {
                        showToast('info', data.message);
                    }
                } else {
                    alertBox.className = 'mt-2 small alert alert-danger py-2 px-3 rounded-0 text-danger border-danger bg-danger-subtle d-flex align-items-center gap-2';
                    alertBox.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i> ' + (data.message || 'Subscription failed. Please try again.');
                    alertBox.style.display = 'flex';
                }
            })
            .catch(err => {
                btn.disabled = false;
                btnText.classList.remove('d-none');
                btnSpinner.classList.add('d-none');
                alertBox.className = 'mt-2 small alert alert-danger py-2 px-3 rounded-0 text-danger border-danger bg-danger-subtle d-flex align-items-center gap-2';
                alertBox.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i> An error occurred while subscribing. Please try again.';
                alertBox.style.display = 'flex';
            });
        }
        </script>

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
                <a href="{{ route('pages.faq') }}">Help & FAQs</a>
                <a href="{{ route('pages.contact') }}">Contact Us</a>
                <a href="{{ route('pages.shipping') }}">Shipping Policy</a>
                <a href="{{ route('pages.terms') }}">Terms & Conditions</a>
                <a href="{{ route('pages.privacy') }}">Privacy Policy</a>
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

@extends('frontend.layouts.master')
@section('title', 'Contact Us')
@section('content')

{{-- Page Hero --}}
<div style="background-color: var(--th-gray-bg); border-bottom: 1px solid var(--th-gray-border); padding: 50px 0 60px;">
    <div class="container">
        <div class="mb-4 d-flex justify-content-center">
            @include('frontend.layouts.breadcrumbs', [
                'items' => [
                    'Contact Us' => null,
                ]
            ])
        </div>
        <div class="text-center">
            <span class="text-uppercase small fw-bold text-muted d-block mb-2" style="letter-spacing: 0.2em;">We Would Love to Hear From You</span>
            <h1 class="th-serif display-4 mb-3">Contact Us</h1>
        <p class="lead text-secondary mx-auto" style="max-width: 580px;">
            Have a question, need styling advice, or want to share feedback? Our concierge team is here to help.
        </p>
    </div>
</div>

<div class="container" style="padding-top: 80px; padding-bottom: 80px;">
    <div class="row g-5">

        {{-- Contact Info Column --}}
        <div class="col-lg-4">
            <h4 class="th-serif mb-4">Get In Touch</h4>

            <div class="d-flex gap-3 mb-4">
                <div class="flex-shrink-0 border border-dark d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="fa fa-location-dot text-dark"></i>
                </div>
                <div>
                    <div class="fw-semibold mb-1">Our Location</div>
                    <div class="small text-secondary">{{ \App\Models\SiteSetting::get('site_address', '100 Fashion District, Style Ave, NY 10001') }}</div>
                </div>
            </div>

            <div class="d-flex gap-3 mb-4">
                <div class="flex-shrink-0 border border-dark d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="fa fa-envelope text-dark"></i>
                </div>
                <div>
                    <div class="fw-semibold mb-1">Email Us</div>
                    <a href="mailto:{{ \App\Models\SiteSetting::get('site_email', 'hello@thehanger.com') }}" class="small text-secondary">
                        {{ \App\Models\SiteSetting::get('site_email', 'hello@thehanger.com') }}
                    </a>
                </div>
            </div>

            <div class="d-flex gap-3 mb-4">
                <div class="flex-shrink-0 border border-dark d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="fa fa-phone text-dark"></i>
                </div>
                <div>
                    <div class="fw-semibold mb-1">Call Us</div>
                    <div class="small text-secondary">{{ \App\Models\SiteSetting::get('site_phone', '+1 800 555-0199') }}</div>
                    <div class="small text-muted">Mon–Sat, 9am – 6pm IST</div>
                </div>
            </div>

            <div class="d-flex gap-3 mb-5">
                <div class="flex-shrink-0 border border-dark d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="fa fa-clock text-dark"></i>
                </div>
                <div>
                    <div class="fw-semibold mb-1">Business Hours</div>
                    <div class="small text-secondary">Monday – Saturday: 9:00 AM – 6:00 PM</div>
                    <div class="small text-muted">Sunday: Closed</div>
                </div>
            </div>

            <div class="border-top border-dark border-opacity-10 pt-4">
                <div class="fw-semibold mb-3 small text-uppercase" style="letter-spacing: 0.1em;">Follow Us</div>
                <div class="d-flex gap-3">
                    @if($fb = \App\Models\SiteSetting::get('facebook_url'))
                        <a href="{{ $fb }}" target="_blank" class="border border-dark d-flex align-items-center justify-content-center" style="width:38px;height:38px;"><i class="fab fa-facebook-f text-dark"></i></a>
                    @endif
                    @if($ig = \App\Models\SiteSetting::get('instagram_url'))
                        <a href="{{ $ig }}" target="_blank" class="border border-dark d-flex align-items-center justify-content-center" style="width:38px;height:38px;"><i class="fab fa-instagram text-dark"></i></a>
                    @endif
                    @if($tw = \App\Models\SiteSetting::get('twitter_url'))
                        <a href="{{ $tw }}" target="_blank" class="border border-dark d-flex align-items-center justify-content-center" style="width:38px;height:38px;"><i class="fab fa-x-twitter text-dark"></i></a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Contact Form Column --}}
        <div class="col-lg-8">
            <div class="border border-dark border-opacity-10 p-5">
                <h4 class="th-serif mb-4">Send Us a Message</h4>

                @if(session('success'))
                    <div class="alert alert-success border-0 rounded-0 mb-4 p-3">
                        <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                        @auth
                            <div class="mt-2">
                                <a href="{{ route('customer.messages.index') }}" class="btn btn-sm btn-dark">View Support Conversations</a>
                            </div>
                        @endauth
                    </div>
                @endif

                @auth
                    @php
                        $myInquiriesCount = 0;
                        try {
                            if (\Illuminate\Support\Facades\Schema::hasTable('contact_messages')) {
                                $myInquiriesCount = \App\Models\ContactMessage::where('user_id', auth()->id())->count();
                            }
                        } catch (\Throwable $e) {
                            $myInquiriesCount = 0;
                        }
                    @endphp
                    @if($myInquiriesCount > 0)
                        <div class="alert alert-light border border-dark border-opacity-10 d-flex align-items-center justify-content-between mb-4 p-3">
                            <div>
                                <i class="fa fa-comments text-dark me-2"></i>
                                <span class="small fw-semibold">You have {{ $myInquiriesCount }} existing support message thread(s).</span>
                            </div>
                            <a href="{{ route('customer.messages.index') }}" class="btn btn-sm btn-outline-dark">
                                View My Inquiries
                            </a>
                        </div>
                    @endif
                @endauth

                <form action="{{ route('pages.contact.submit') }}" method="POST">
                    @csrf
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase" style="letter-spacing: 0.08em;">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}"
                                class="form-control rounded-0 @error('name') is-invalid @enderror"
                                placeholder="Your full name" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase" style="letter-spacing: 0.08em;">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}"
                                class="form-control rounded-0 @error('email') is-invalid @enderror"
                                placeholder="your@email.com" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase" style="letter-spacing: 0.08em;">Phone Number (Optional)</label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()?->phone) }}"
                                class="form-control rounded-0 @error('phone') is-invalid @enderror"
                                placeholder="+1 (555) 000-0000">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-uppercase" style="letter-spacing: 0.08em;">Subject <span class="text-danger">*</span></label>
                            <input type="text" name="subject" value="{{ old('subject') }}"
                                class="form-control rounded-0 @error('subject') is-invalid @enderror"
                                placeholder="e.g. Order Tracking, Sizing Advice, General Inquiry" required>
                            @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold text-uppercase" style="letter-spacing: 0.08em;">Message <span class="text-danger">*</span></label>
                            <textarea name="message" rows="6"
                                class="form-control rounded-0 @error('message') is-invalid @enderror"
                                placeholder="Tell us how we can assist you..." required>{{ old('message') }}</textarea>
                            @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn-th-solid px-5 py-3">
                                <i class="fa fa-paper-plane me-2"></i> Send Inquiry Message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

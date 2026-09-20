@extends('admin.layouts.master')

@section('title', 'General Store Settings')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-sliders me-2 text-primary"></i>General Store Settings</h5>
    </div>

    <div class="card-body p-4">
        @if(session('success'))
            <div class="alert alert-success mb-4">
                <i class="fa fa-circle-check me-1"></i> {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.settings.general.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Section 1: Website Branding & Identity Card Div -->
            <div class="card mb-4 bg-light border">
                <div class="card-header bg-white font-weight-bold text-dark py-3">
                    <i class="fa fa-globe me-2 text-primary"></i>Website Identity & Branding
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- Website Name Field -->
                        <div class="col-md-6">
                            <label for="site_name" class="form-label font-weight-bold">Store / Website Name <span class="text-danger">*</span></label>
                            <input type="text" name="site_name" id="site_name" class="form-control @error('site_name') is-invalid @enderror" value="{{ old('site_name', $siteName) }}" required placeholder="e.g. ecommerce">
                            <small class="text-muted d-block mt-1">This name will be displayed in the sidebar, tab titles, and footer.</small>
                            @error('site_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Website Icon / Favicon Field -->
                        <div class="col-md-6">
                            <label for="site_favicon" class="form-label font-weight-bold">Website Icon / Favicon</label>
                            <div class="d-flex align-items-center gap-3">
                                <div>
                                    @if($siteFavicon)
                                        <img src="{{ asset('storage/' . $siteFavicon) }}" class="rounded border p-2 bg-white shadow-sm" style="width: 50px; height: 50px; object-fit: contain;">
                                    @else
                                        <div class="bg-white rounded border p-2 text-center text-muted shadow-sm d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="fa fa-shopping-bag fs-4 text-primary"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <input type="file" name="site_favicon" id="site_favicon" class="form-control @error('site_favicon') is-invalid @enderror" accept="image/x-icon,image/png,image/jpeg,image/svg+xml">
                                    <small class="text-muted d-block mt-1">PNG, ICO, or SVG (Square ratio, max 2MB).</small>
                                    @error('site_favicon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Social Media Profile Links Card Div -->
            <div class="card mb-4 bg-light border">
                <div class="card-header bg-white font-weight-bold text-dark py-3">
                    <i class="fa fa-share-nodes me-2 text-primary"></i>Social Media Links & Channels
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <!-- Facebook -->
                        <div class="col-md-6">
                            <label for="facebook_url" class="form-label font-weight-bold">Facebook Page URL</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-primary"><i class="fab fa-facebook-f"></i></span>
                                <input type="url" name="facebook_url" id="facebook_url" class="form-control @error('facebook_url') is-invalid @enderror" value="{{ old('facebook_url', $facebookUrl) }}" placeholder="https://facebook.com/your-store">
                            </div>
                            @error('facebook_url')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Twitter / X -->
                        <div class="col-md-6">
                            <label for="twitter_url" class="form-label font-weight-bold">Twitter / X Handle URL</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-dark"><i class="fab fa-x-twitter"></i></span>
                                <input type="url" name="twitter_url" id="twitter_url" class="form-control @error('twitter_url') is-invalid @enderror" value="{{ old('twitter_url', $twitterUrl) }}" placeholder="https://twitter.com/your-store">
                            </div>
                            @error('twitter_url')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Instagram -->
                        <div class="col-md-4">
                            <label for="instagram_url" class="form-label font-weight-bold">Instagram URL</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-danger"><i class="fab fa-instagram"></i></span>
                                <input type="url" name="instagram_url" id="instagram_url" class="form-control @error('instagram_url') is-invalid @enderror" value="{{ old('instagram_url', $instagramUrl) }}" placeholder="https://instagram.com/your-store">
                            </div>
                            @error('instagram_url')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- LinkedIn -->
                        <div class="col-md-4">
                            <label for="linkedin_url" class="form-label font-weight-bold">LinkedIn URL</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-primary"><i class="fab fa-linkedin-in"></i></span>
                                <input type="url" name="linkedin_url" id="linkedin_url" class="form-control @error('linkedin_url') is-invalid @enderror" value="{{ old('linkedin_url', $linkedinUrl) }}" placeholder="https://linkedin.com/company/your-store">
                            </div>
                            @error('linkedin_url')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- YouTube -->
                        <div class="col-md-4">
                            <label for="youtube_url" class="form-label font-weight-bold">YouTube Channel URL</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white text-danger"><i class="fab fa-youtube"></i></span>
                                <input type="url" name="youtube_url" id="youtube_url" class="form-control @error('youtube_url') is-invalid @enderror" value="{{ old('youtube_url', $youtubeUrl) }}" placeholder="https://youtube.com/@your-store">
                            </div>
                            @error('youtube_url')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 3: Contact & Location Information Card Div -->
            <div class="card mb-4 bg-light border">
                <div class="card-header bg-white font-weight-bold text-dark py-3">
                    <i class="fa fa-address-card me-2 text-primary"></i>Contact & Store Location Details
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="site_email" class="form-label font-weight-bold">Support Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="site_email" id="site_email" class="form-control @error('site_email') is-invalid @enderror" value="{{ old('site_email', $siteEmail) }}" required>
                            @error('site_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="site_phone" class="form-label font-weight-bold">Contact Phone Number</label>
                            <input type="text" name="site_phone" id="site_phone" class="form-control @error('site_phone') is-invalid @enderror" value="{{ old('site_phone', $sitePhone) }}">
                            @error('site_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="site_address" class="form-label font-weight-bold">Physical Store Address</label>
                        <textarea name="site_address" id="site_address" rows="2" class="form-control @error('site_address') is-invalid @enderror" placeholder="Store street, city, postal address...">{{ old('site_address', $siteAddress) }}</textarea>
                        @error('site_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
            <!-- Section 4: GST & Tax Invoice Settings Card Div -->
            <div class="card mb-4 bg-light border">
                <div class="card-header bg-white font-weight-bold text-dark py-3 d-flex justify-content-between align-items-center">
                    <div><i class="fa fa-file-invoice me-2 text-primary"></i>GST & Tax Invoice Configuration</div>
                    <span class="badge bg-primary text-white">GST Invoicing Active</span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="company_legal_name" class="form-label font-weight-bold">Registered Legal Entity / Business Name</label>
                            <input type="text" name="company_legal_name" id="company_legal_name" class="form-control @error('company_legal_name') is-invalid @enderror" value="{{ old('company_legal_name', $companyLegalName) }}" placeholder="e.g. YourWish Lifestyle Pvt. Ltd.">
                            <small class="text-muted">Printed on top of official GST invoices.</small>
                            @error('company_legal_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="company_gstin" class="form-label font-weight-bold">Seller GSTIN (GST Number)</label>
                            <input type="text" name="company_gstin" id="company_gstin" class="form-control font-monospace text-uppercase @error('company_gstin') is-invalid @enderror" value="{{ old('company_gstin', $companyGstin) }}" placeholder="e.g. 24AAACT1234F1Z5">
                            <small class="text-muted">15-digit GST Identification Number.</small>
                            @error('company_gstin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="company_pan" class="form-label font-weight-bold">Company PAN Number</label>
                            <input type="text" name="company_pan" id="company_pan" class="form-control font-monospace text-uppercase @error('company_pan') is-invalid @enderror" value="{{ old('company_pan', $companyPan) }}" placeholder="e.g. AAACT1234F">
                        </div>

                        <div class="col-md-4">
                            <label for="company_state" class="form-label font-weight-bold">Seller State Name</label>
                            <input type="text" name="company_state" id="company_state" class="form-control @error('company_state') is-invalid @enderror" value="{{ old('company_state', $companyState) }}" placeholder="e.g. Gujarat">
                            <small class="text-muted">Used to split CGST+SGST vs IGST.</small>
                        </div>

                        <div class="col-md-2">
                            <label for="company_state_code" class="form-label font-weight-bold">State Code</label>
                            <input type="text" name="company_state_code" id="company_state_code" class="form-control font-monospace @error('company_state_code') is-invalid @enderror" value="{{ old('company_state_code', $companyStateCode) }}" placeholder="e.g. 24">
                        </div>

                        <div class="col-md-2">
                            <label for="default_gst_rate" class="form-label font-weight-bold">Default GST %</label>
                            <input type="number" name="default_gst_rate" id="default_gst_rate" class="form-control font-monospace @error('default_gst_rate') is-invalid @enderror" value="{{ old('default_gst_rate', $defaultGstRate) }}" placeholder="18" min="0" max="100">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 5: Regional & System Preferences Card Div -->
            <div class="card mb-4 bg-light border">
                <div class="card-header bg-white font-weight-bold text-dark py-3">
                    <i class="fa fa-gear me-2 text-primary"></i>Regional & System Settings
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="currency_symbol" class="form-label font-weight-bold">Currency Symbol <span class="text-danger">*</span></label>
                            <select name="currency_symbol" id="currency_symbol" class="form-select @error('currency_symbol') is-invalid @enderror" required>
                                <option value="$" {{ old('currency_symbol', $currencySymbol) === '$' ? 'selected' : '' }}>USD ($)</option>
                                <option value="₹" {{ old('currency_symbol', $currencySymbol) === '₹' ? 'selected' : '' }}>INR (₹)</option>
                                <option value="€" {{ old('currency_symbol', $currencySymbol) === '€' ? 'selected' : '' }}>EUR (€)</option>
                                <option value="£" {{ old('currency_symbol', $currencySymbol) === '£' ? 'selected' : '' }}>GBP (£)</option>
                            </select>
                            @error('currency_symbol')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="maintenance_mode" class="form-label font-weight-bold">Maintenance Mode <span class="text-danger">*</span></label>
                            <select name="maintenance_mode" id="maintenance_mode" class="form-select @error('maintenance_mode') is-invalid @enderror" required>
                                <option value="0" {{ old('maintenance_mode', $maintenanceMode) == '0' ? 'selected' : '' }}>Normal Operation (Live)</option>
                                <option value="1" {{ old('maintenance_mode', $maintenanceMode) == '1' ? 'selected' : '' }}>Maintenance Mode (Under Construction)</option>
                            </select>
                            @error('maintenance_mode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="footer_text" class="form-label font-weight-bold">Admin Panel Footer Copyright Text</label>
                        <input type="text" name="footer_text" id="footer_text" class="form-control @error('footer_text') is-invalid @enderror" value="{{ old('footer_text', $footerText) }}" placeholder="e.g. © 2026 All rights reserved.">
                        <small class="text-muted">This text will be dynamically displayed in the Admin Panel footer.</small>
                        @error('footer_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold">
                    <i class="fa fa-save me-1"></i> Save All General Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

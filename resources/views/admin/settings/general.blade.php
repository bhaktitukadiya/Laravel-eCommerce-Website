@extends('admin.layouts.master')

@section('title', 'General Store Settings')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-sliders me-2 text-primary"></i>General Store Settings</h5>
    </div>

    <div class="card-body p-4">
        @if(session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.settings.general.update') }}" method="POST">
            @csrf

            <div class="row mb-3">
                <div class="col-md-6 mb-3 mb-md-0">
                    <label for="site_name" class="form-label font-weight-bold">Store / Website Name <span class="text-danger">*</span></label>
                    <input type="text" name="site_name" id="site_name" class="form-control @error('site_name') is-invalid @enderror" value="{{ old('site_name', $siteName) }}" required>
                    @error('site_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="site_email" class="form-label font-weight-bold">Support Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="site_email" id="site_email" class="form-control @error('site_email') is-invalid @enderror" value="{{ old('site_email', $siteEmail) }}" required>
                    @error('site_email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 mb-3 mb-md-0">
                    <label for="site_phone" class="form-label font-weight-bold">Contact Phone Number</label>
                    <input type="text" name="site_phone" id="site_phone" class="form-control @error('site_phone') is-invalid @enderror" value="{{ old('site_phone', $sitePhone) }}">
                    @error('site_phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3 mb-md-0">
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

                <div class="col-md-4">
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

            <div class="mb-4">
                <label for="site_address" class="form-label font-weight-bold">Physical Store Address</label>
                <textarea name="site_address" id="site_address" rows="3" class="form-control @error('site_address') is-invalid @enderror" placeholder="Store street, city, postal address...">{{ old('site_address', $siteAddress) }}</textarea>
                @error('site_address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa fa-save me-1"></i> Save Store Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

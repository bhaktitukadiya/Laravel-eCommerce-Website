@extends('admin.layouts.master')

@section('title', 'UPI Payment Gateway Settings')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-qrcode me-2 text-primary"></i>Free UPI QR Code Payment Settings</h5>
    </div>

    <div class="card-body p-4">
        @if(session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.settings.payment.update') }}" method="POST">
            @csrf

            <div class="row mb-3">
                <div class="col-md-6 mb-3 mb-md-0">
                    <label for="upi_id" class="form-label font-weight-bold">UPI VPA Address (ID) <span class="text-danger">*</span></label>
                    <input type="text" name="upi_id" id="upi_id" class="form-control font-monospace @error('upi_id') is-invalid @enderror" value="{{ old('upi_id', $upiId) }}" required placeholder="e.g. tukadiyabhakti233@oksbi or merchant@upi">
                    <small class="text-muted">Enter your Google Pay, PhonePe, Paytm, or ICICI merchant UPI ID.</small>
                    @error('upi_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="upi_merchant_name" class="form-label font-weight-bold">Merchant / Receiver Name <span class="text-danger">*</span></label>
                    <input type="text" name="upi_merchant_name" id="upi_merchant_name" class="form-control @error('upi_merchant_name') is-invalid @enderror" value="{{ old('upi_merchant_name', $merchantName) }}" required placeholder="e.g. My Online Store">
                    <small class="text-muted">Displayed on the customer's UPI payment app screen.</small>
                    @error('upi_merchant_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6 mb-3 mb-md-0">
                    <label for="upi_qr_enabled" class="form-label font-weight-bold">Enable UPI Payment Gateway <span class="text-danger">*</span></label>
                    <select name="upi_qr_enabled" id="upi_qr_enabled" class="form-select @error('upi_qr_enabled') is-invalid @enderror" required>
                        <option value="1" {{ old('upi_qr_enabled', $qrEnabled) == '1' ? 'selected' : '' }}>Enabled (Show UPI QR Code option at checkout)</option>
                        <option value="0" {{ old('upi_qr_enabled', $qrEnabled) == '0' ? 'selected' : '' }}>Disabled</option>
                    </select>
                    @error('upi_qr_enabled')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="upi_instructions" class="form-label font-weight-bold">Payment Instructions for Customer</label>
                <textarea name="upi_instructions" id="upi_instructions" rows="3" class="form-control @error('upi_instructions') is-invalid @enderror" placeholder="Instructions shown on the customer payment screen...">{{ old('upi_instructions', $instructions) }}</textarea>
                @error('upi_instructions')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa fa-save me-1"></i> Save Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

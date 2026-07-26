@extends('admin.layouts.master')

@section('title', 'Add Permission')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-plus me-2 text-primary"></i>Add New Permission</h5>
        <a href="{{ route('permissions.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left me-1"></i> Back to Permissions
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('permissions.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="name" class="form-label font-weight-bold">Permission Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control font-monospace @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. brand.create, coupon.view, order.ship" required>
                <small class="text-muted">Use dot notation format like <code>module.action</code> (e.g., <code>product.create</code>).</small>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('permissions.index') }}" class="btn btn-secondary px-4">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa fa-save me-1"></i> Save Permission
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

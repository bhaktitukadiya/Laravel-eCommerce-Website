@extends('admin.layouts.master')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-edit me-2"></i>Edit Brand</h5>
        <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left me-1"></i> Back to Brands
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label font-weight-bold">Brand Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $brand->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="logo" class="form-label font-weight-bold">Brand Logo</label>
                @if($brand->logo)
                    <div class="mb-2">
                        <img src="{{ \Illuminate\Support\Str::startsWith($brand->logo, ['http://', 'https://']) ? $brand->logo : asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}" class="rounded border p-1 bg-white" style="height: 50px; object-fit: contain;">
                    </div>
                @endif
                <input type="file" name="logo" id="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
                @error('logo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                    <label for="is_featured" class="form-label font-weight-bold">Is Featured? <span class="text-danger">*</span></label>
                    <select name="is_featured" id="is_featured" class="form-select @error('is_featured') is-invalid @enderror" required>
                        <option value="0" {{ old('is_featured', $brand->is_featured) == 0 ? 'selected' : '' }}>No</option>
                        <option value="1" {{ old('is_featured', $brand->is_featured) == 1 ? 'selected' : '' }}>Yes</option>
                    </select>
                    @error('is_featured')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label font-weight-bold">Status <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="1" {{ old('status', $brand->status) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $brand->status) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa fa-save me-1"></i> Update Brand
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

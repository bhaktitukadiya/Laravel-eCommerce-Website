@extends('admin.layouts.master')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-edit me-2 text-primary"></i>Edit Category</h5>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-arrow-left me-1"></i> Back to Categories
                </a>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @if($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-4">
                        {{-- 1. General Details --}}
                        <div class="col-12">
                            <h6 class="text-uppercase text-muted fw-bold pb-2 border-bottom" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                <i class="fa fa-tag me-1"></i> Category Details
                            </h6>
                        </div>

                        <div class="col-md-8">
                            <label for="name" class="form-label fw-semibold small">Category Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="1" {{ old('status', $category->status) == 1 ? 'selected' : '' }}>Active (Visible on Store)</option>
                                <option value="0" {{ old('status', $category->status) == 0 ? 'selected' : '' }}>Inactive (Hidden)</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- 2. Visual Media (Icon & Banner) --}}
                        <div class="col-12 mt-4">
                            <h6 class="text-uppercase text-muted fw-bold pb-2 border-bottom" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                <i class="fa fa-image me-1"></i> Visual Media & Promotional Banners
                            </h6>
                        </div>

                        {{-- Category Icon / Thumbnail --}}
                        <div class="col-md-5">
                            <label class="form-label fw-semibold small">Category Thumbnail / Icon</label>
                            <input type="file" name="image" id="catImageInput" class="form-control form-control-sm @error('image') is-invalid @enderror mb-2" accept="image/*" onchange="previewMedia(this, 'catImagePreview')">
                            <input type="url" name="image_url" id="catImageUrlInput" class="form-control form-control-sm @error('image_url') is-invalid @enderror" value="{{ old('image_url', str_starts_with($category->image ?? '', 'http') ? $category->image : '') }}" placeholder="Or paste direct image URL (https://...)" oninput="previewMediaUrl(this, 'catImagePreview')">
                            <small class="text-muted d-block mt-1">Leave empty to keep existing thumbnail.</small>
                            <div class="mt-2 border rounded p-1 {{ $category->image_url ? '' : 'd-none' }}" id="catImagePreviewBox" style="width: 100px; height: 100px; overflow: hidden; background: #fafafa;">
                                <img id="catImagePreview" src="{{ $category->image_url ?? '' }}" class="img-fluid rounded" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </div>

                        {{-- Category Header Banner --}}
                        <div class="col-md-7">
                            <label class="form-label fw-semibold small">Category Header Promotional Banner <span class="badge bg-primary-subtle text-primary border ms-1">Wide Hero</span></label>
                            <input type="file" name="banner_image" id="catBannerInput" class="form-control form-control-sm @error('banner_image') is-invalid @enderror mb-2" accept="image/*" onchange="previewMedia(this, 'catBannerPreview')">
                            <input type="url" name="banner_image_url" id="catBannerUrlInput" class="form-control form-control-sm @error('banner_image_url') is-invalid @enderror" value="{{ old('banner_image_url', str_starts_with($category->banner_image ?? '', 'http') ? $category->banner_image : '') }}" placeholder="Or paste direct banner URL (https://...)" oninput="previewMediaUrl(this, 'catBannerPreview')">
                            <small class="text-muted d-block mt-1">Leave empty to keep existing banner (Recommended: 1400x350px or 1920x450px).</small>
                            <div class="mt-2 border rounded p-1 {{ $category->banner_image_url ? '' : 'd-none' }}" id="catBannerPreviewBox" style="max-height: 140px; overflow: hidden; background: #fafafa;">
                                <img id="catBannerPreview" src="{{ $category->banner_image_url ?? '' }}" class="img-fluid rounded" style="width: 100%; height: 130px; object-fit: cover; object-position: center;">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa fa-save me-1"></i> Update Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function previewMedia(input, previewId) {
        const preview = document.getElementById(previewId);
        const box = document.getElementById(previewId + 'Box');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                box.classList.remove('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewMediaUrl(input, previewId) {
        const preview = document.getElementById(previewId);
        const box = document.getElementById(previewId + 'Box');
        const url = input.value.trim();
        if (url && (url.startsWith('http://') || url.startsWith('https://'))) {
            preview.src = url;
            box.classList.remove('d-none');
        }
    }
</script>
@endsection

@extends('admin.layouts.master')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 font-weight-bold text-dark"><i class="fa-solid fa-pencil me-2 text-dark"></i>Edit Hero Carousel Slide</h5>
                <a href="{{ route('admin.sliders.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-arrow-left me-1"></i> Back to Sliders
                </a>
            </div>

            <form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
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
                        {{-- 1. Slide Titles & Text Content --}}
                        <div class="col-12">
                            <h6 class="text-uppercase text-muted fw-bold pb-2 border-bottom" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                <i class="fa fa-heading me-1"></i> Slide Content & Typography
                            </h6>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Badge / Promo Tag</label>
                            <input type="text" name="badge" class="form-control @error('badge') is-invalid @enderror" value="{{ old('badge', $slider->badge) }}" placeholder="e.g. 50-80% OFF, NEW IN, EXCLUSIVE">
                            <small class="text-muted">Top highlight badge (optional).</small>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-semibold small">Main Headline / Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $slider->title) }}" placeholder="e.g. The Art Of Modern Luxury" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Sub-Headline / Offer</label>
                            <input type="text" name="subtitle" class="form-control @error('subtitle') is-invalid @enderror" value="{{ old('subtitle', $slider->subtitle) }}" placeholder="e.g. Up to 70% Off On Top International Brands">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Sort Order / Serial Number <span class="text-danger">*</span></label>
                            <input type="number" name="serial_number" class="form-control @error('serial_number') is-invalid @enderror" value="{{ old('serial_number', $slider->serial_number) }}" min="0" required>
                            <small class="text-muted">Slides will appear in ascending order (1, 2, 3...).</small>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small">Description Narrative</label>
                            <textarea name="description" rows="2" class="form-control @error('description') is-invalid @enderror" placeholder="Optional editorial description or campaign details...">{{ old('description', $slider->description) }}</textarea>
                        </div>

                        {{-- 2. Call to Action Buttons & Links --}}
                        <div class="col-12 mt-4">
                            <h6 class="text-uppercase text-muted fw-bold pb-2 border-bottom" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                <i class="fa fa-link me-1"></i> Buttons & Target Links
                            </h6>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Primary Button Text</label>
                            <input type="text" name="btn_text" class="form-control @error('btn_text') is-invalid @enderror" value="{{ old('btn_text', $slider->btn_text) }}" placeholder="e.g. Shop Collection">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Primary Button Link URL</label>
                            <input type="text" name="btn_link" class="form-control @error('btn_link') is-invalid @enderror" value="{{ old('btn_link', $slider->btn_link) }}" placeholder="e.g. /shop, /shop?category=1">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Secondary Button Text (Optional)</label>
                            <input type="text" name="btn_text_2" class="form-control @error('btn_text_2') is-invalid @enderror" value="{{ old('btn_text_2', $slider->btn_text_2) }}" placeholder="e.g. Explore Deals">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Secondary Button Link URL (Optional)</label>
                            <input type="text" name="btn_link_2" class="form-control @error('btn_link_2') is-invalid @enderror" value="{{ old('btn_link_2', $slider->btn_link_2) }}" placeholder="e.g. /shop?on_sale=1">
                        </div>

                        {{-- 3. Visual Styling & Images --}}
                        <div class="col-12 mt-4">
                            <h6 class="text-uppercase text-muted fw-bold pb-2 border-bottom" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                <i class="fa fa-image me-1"></i> Banner Images & Styling
                            </h6>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Desktop Banner Image</label>
                            <input type="file" name="image" id="desktopImageInput" class="form-control @error('image') is-invalid @enderror mb-2" accept="image/*" onchange="previewImage(this, 'desktopPreview')">
                            <input type="url" name="image_url" id="desktopUrlInput" class="form-control form-control-sm @error('image_url') is-invalid @enderror" value="{{ old('image_url', str_starts_with($slider->image ?? '', 'http') ? $slider->image : '') }}" placeholder="Or paste direct image URL (https://...)" oninput="previewUrl(this, 'desktopPreview')">
                            <small class="text-muted d-block mt-1">Leave empty to keep existing banner. Recommended: 1920x600px.</small>
                            <div class="mt-2 border rounded p-1" id="desktopPreviewBox" style="max-height: 180px; overflow: hidden; background: #fafafa;">
                                <img id="desktopPreview" src="{{ $slider->image_url }}" class="img-fluid rounded" style="width: 100%; height: 160px; object-fit: cover;">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Mobile Banner Image (Optional)</label>
                            <input type="file" name="mobile_image" id="mobileImageInput" class="form-control @error('mobile_image') is-invalid @enderror mb-2" accept="image/*" onchange="previewImage(this, 'mobilePreview')">
                            <input type="url" name="mobile_image_url" id="mobileUrlInput" class="form-control form-control-sm @error('mobile_image_url') is-invalid @enderror" value="{{ old('mobile_image_url', str_starts_with($slider->mobile_image ?? '', 'http') ? $slider->mobile_image : '') }}" placeholder="Or paste direct mobile image URL (https://...)" oninput="previewUrl(this, 'mobilePreview')">
                            <small class="text-muted d-block mt-1">Leave empty to keep existing mobile banner. Recommended: 800x800px.</small>
                            <div class="mt-2 border rounded p-1 {{ $slider->mobile_image_url ? '' : 'd-none' }}" id="mobilePreviewBox" style="max-height: 180px; overflow: hidden; background: #fafafa;">
                                <img id="mobilePreview" src="{{ $slider->mobile_image_url ?? '' }}" class="img-fluid rounded" style="width: 100%; height: 160px; object-fit: contain;">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Text Overlay Color Theme <span class="text-danger">*</span></label>
                            <select name="text_color" class="form-select @error('text_color') is-invalid @enderror" required>
                                <option value="dark" {{ old('text_color', $slider->text_color) === 'dark' ? 'selected' : '' }}>Dark Text (for Light background banners)</option>
                                <option value="light" {{ old('text_color', $slider->text_color) === 'light' ? 'selected' : '' }}>Light/White Text (for Dark background banners)</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Text Alignment <span class="text-danger">*</span></label>
                            <select name="text_position" class="form-select @error('text_position') is-invalid @enderror" required>
                                <option value="left" {{ old('text_position', $slider->text_position) === 'left' ? 'selected' : '' }}>Left Aligned (YOURWISH Classic)</option>
                                <option value="center" {{ old('text_position', $slider->text_position) === 'center' ? 'selected' : '' }}>Center Aligned</option>
                                <option value="right" {{ old('text_position', $slider->text_position) === 'right' ? 'selected' : '' }}>Right Aligned</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="1" {{ old('status', $slider->status) == '1' ? 'selected' : '' }}>Active (Visible on Home)</option>
                                <option value="0" {{ old('status', $slider->status) == '0' ? 'selected' : '' }}>Inactive (Hidden)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light py-3 d-flex justify-content-between align-items-center">
                    <a href="{{ route('admin.sliders.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-dark px-4">
                        <i class="fa fa-save me-1"></i> Update Hero Slide
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(input, previewId) {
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

    function previewUrl(input, previewId) {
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

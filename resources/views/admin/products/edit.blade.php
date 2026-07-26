@extends('admin.layouts.master')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-edit me-2"></i>Edit Product</h5>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left me-1"></i> Back to Products
        </a>
    </div>
    <div class="card-body p-4">
        @if(session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Basic Info -->
            <div class="row">
                <div class="col-md-5 mb-3">
                    <label for="name" class="form-label font-weight-bold">Product Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3 mb-3">
                    <label for="category_id" class="form-label font-weight-bold">Category <span class="text-danger">*</span></label>
                    <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2 mb-3">
                    <label for="sub_category_id" class="form-label font-weight-bold">Sub Category</label>
                    <select name="sub_category_id" id="sub_category_id" class="form-select @error('sub_category_id') is-invalid @enderror">
                        <option value="">-- Select Sub Category --</option>
                        @foreach($subCategories as $subCategory)
                            <option value="{{ $subCategory->id }}" {{ old('sub_category_id', $product->sub_category_id) == $subCategory->id ? 'selected' : '' }}>
                                {{ $subCategory->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('sub_category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2 mb-3">
                    <label for="brand_id" class="form-label font-weight-bold">Brand</label>
                    <select name="brand_id" id="brand_id" class="form-select @error('brand_id') is-invalid @enderror">
                        <option value="">-- Select Brand --</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('brand_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Pricing & Inventory -->
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="price" class="form-label font-weight-bold">Regular Price ($) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="sale_price" class="form-label font-weight-bold">Sale Price ($)</label>
                    <input type="number" step="0.01" name="sale_price" id="sale_price" class="form-control @error('sale_price') is-invalid @enderror" value="{{ old('sale_price', $product->sale_price) }}">
                    @error('sale_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="quantity" class="form-label font-weight-bold">Stock Quantity <span class="text-danger">*</span></label>
                    <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', $product->quantity) }}" required>
                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Discount Section -->
            <div class="card mb-4 bg-light border">
                <div class="card-header bg-white font-weight-bold d-flex justify-content-between align-items-center">
                    <span><i class="fa fa-percent me-2 text-primary"></i>Product Discount Settings</span>
                    @if($product->discounted_price < $product->price)
                        <span class="badge bg-success">Effective Discounted Price: ${{ number_format($product->discounted_price, 2) }}</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="discount_type" class="form-label font-weight-bold">Discount Type</label>
                            <select name="discount_type" id="discount_type" class="form-select @error('discount_type') is-invalid @enderror">
                                <option value="">No Discount</option>
                                <option value="percent" {{ old('discount_type', $product->discount_type) == 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                                <option value="fixed" {{ old('discount_type', $product->discount_type) == 'fixed' ? 'selected' : '' }}>Fixed Amount ($)</option>
                            </select>
                            @error('discount_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="discount_value" class="form-label font-weight-bold">Discount Value</label>
                            <input type="number" step="0.01" name="discount_value" id="discount_value" class="form-control @error('discount_value') is-invalid @enderror" value="{{ old('discount_value', $product->discount_value) }}">
                            @error('discount_value')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="discount_start_date" class="form-label font-weight-bold">Start Date</label>
                            <input type="datetime-local" name="discount_start_date" id="discount_start_date" class="form-control @error('discount_start_date') is-invalid @enderror" value="{{ old('discount_start_date', $product->discount_start_date ? $product->discount_start_date->format('Y-m-d\TH:i') : '') }}">
                            @error('discount_start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="discount_end_date" class="form-label font-weight-bold">End Date</label>
                            <input type="datetime-local" name="discount_end_date" id="discount_end_date" class="form-control @error('discount_end_date') is-invalid @enderror" value="{{ old('discount_end_date', $product->discount_end_date ? $product->discount_end_date->format('Y-m-d\TH:i') : '') }}">
                            @error('discount_end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Thumbnail & Video -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label font-weight-bold">Thumbnail Image</label>
                    @if($product->image)
                        <div class="mb-2">
                            <img src="{{ \Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="rounded border" style="width: 70px; height: 70px; object-fit: cover;">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="video_link" class="form-label font-weight-bold">Video Gallery URL</label>
                    <input type="url" name="video_link" id="video_link" class="form-control @error('video_link') is-invalid @enderror" value="{{ old('video_link', $product->video_link) }}" placeholder="https://youtube.com/watch?v=...">
                    @error('video_link')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Existing Image Gallery -->
            <div class="mb-4">
                <label class="form-label font-weight-bold">Current Image Gallery</label>
                @if($product->images->count() > 0)
                    <div class="d-flex flex-wrap gap-3 mb-3">
                        @foreach($product->images as $galleryImg)
                            <div class="position-relative border rounded p-1 bg-white" style="width: 100px; height: 100px;">
                                <img src="{{ asset('storage/' . $galleryImg->image) }}" class="w-100 h-100 rounded" style="object-fit: cover;">
                                <form action="{{ route('admin.products.gallery.destroy', $galleryImg->id) }}" method="POST" class="position-absolute top-0 end-0 p-1" onsubmit="return confirm('Remove this image?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger p-0 px-1" title="Delete Image" type="submit">&times;</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted small">No extra gallery images uploaded yet.</p>
                @endif

                <label for="gallery" class="form-label font-weight-bold">Add More Gallery Images</label>
                <input type="file" name="gallery[]" id="gallery" class="form-control @error('gallery.*') is-invalid @enderror" accept="image/*" multiple>
                @error('gallery.*')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- SKU & Status -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="sku" class="form-label font-weight-bold">SKU (Stock Keeping Unit)</label>
                    <input type="text" name="sku" id="sku" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku', $product->sku) }}">
                    @error('sku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label font-weight-bold">Status <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="1" {{ old('status', $product->status) == 1 ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('status', $product->status) == 0 ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="description" class="form-label font-weight-bold">Description</label>
                <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa fa-save me-1"></i> Update Product
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

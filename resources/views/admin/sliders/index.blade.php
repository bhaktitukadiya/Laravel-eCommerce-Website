@extends('admin.layouts.master')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa-solid fa-images me-2 text-dark"></i>Hero Carousel Sliders</h5>
        <a href="{{ route('admin.sliders.create') }}" class="btn btn-dark btn-sm">
            <i class="fa fa-plus me-1"></i> Add New Slide
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-body bg-light border-bottom py-3">
        <form action="{{ route('admin.sliders.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="fa fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search title, badge, subtitle..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active Only</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive Only</option>
                </select>
            </div>

            <div class="col-md-2">
                <div class="d-flex align-items-center">
                    <label class="form-label me-1 mb-0 text-nowrap small text-muted">Show:</label>
                    <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    </select>
                </div>
            </div>

            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-dark w-100"><i class="fa fa-filter me-1"></i> Filter</button>
                @if(request()->hasAny(['search', 'status', 'per_page']))
                    <a href="{{ route('admin.sliders.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters"><i class="fa fa-rotate"></i></a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        @if(session('success'))
            <div class="alert alert-dark m-3 alert-dismissible fade show text-white" role="alert" style="background-color: #111827;">
                <i class="fa fa-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 70px;">Order</th>
                        <th style="width: 140px;">Banner Preview</th>
                        <th>Slide Content & Text</th>
                        <th>Buttons & Links</th>
                        <th>Text Style</th>
                        <th class="text-center" style="width: 110px;">Status</th>
                        <th class="text-end pe-3" style="width: 130px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sliders as $slider)
                        <tr>
                            <td class="ps-3">
                                <span class="badge bg-dark font-monospace">{{ $slider->serial_number }}</span>
                            </td>
                            <td>
                                <div class="position-relative border rounded overflow-hidden" style="width: 130px; height: 60px; background-color: #f8f9fa;">
                                    <img src="{{ $slider->image_url }}" alt="{{ $slider->title }}" class="w-100 h-100 object-fit-cover">
                                    @if($slider->mobile_image)
                                        <span class="position-absolute bottom-0 end-0 badge bg-dark text-white rounded-0" style="font-size: 0.6rem;" title="Has separate mobile banner">Mobile</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($slider->badge)
                                    <span class="badge bg-danger text-uppercase mb-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">{{ $slider->badge }}</span>
                                @endif
                                <div class="fw-bold text-dark">{{ $slider->title }}</div>
                                @if($slider->subtitle)
                                    <div class="small text-muted">{{ $slider->subtitle }}</div>
                                @endif
                                @if($slider->description)
                                    <small class="text-secondary d-block mt-1 text-truncate" style="max-width: 320px;">{{ $slider->description }}</small>
                                @endif
                            </td>
                            <td>
                                <div class="small">
                                    <strong>Button 1:</strong> <span class="badge bg-light text-dark border">{{ $slider->btn_text ?: 'Shop Now' }}</span>
                                    <div class="text-muted text-truncate" style="max-width: 200px;">&rarr; {{ $slider->btn_link ?: '/shop' }}</div>
                                </div>
                                @if($slider->btn_text_2)
                                    <div class="small mt-1">
                                        <strong>Button 2:</strong> <span class="badge bg-light text-dark border">{{ $slider->btn_text_2 }}</span>
                                        <div class="text-muted text-truncate" style="max-width: 200px;">&rarr; {{ $slider->btn_link_2 }}</div>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $slider->text_color === 'light' ? 'bg-dark text-white' : 'bg-light text-dark border' }} text-capitalize">
                                    {{ $slider->text_color }} Theme
                                </span>
                                <div class="small text-muted mt-1 text-capitalize"><i class="fa fa-align-{{ $slider->text_position }}"></i> {{ $slider->text_position }}</div>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.sliders.toggle-status', $slider->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm p-0 border-0 bg-transparent" title="Click to toggle status">
                                        <span class="badge {{ $slider->status ? 'bg-success' : 'bg-danger' }} rounded-pill px-2 py-1">
                                            <i class="fa {{ $slider->status ? 'fa-check' : 'fa-times' }} me-1"></i>
                                            {{ $slider->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </button>
                                </form>
                            </td>
                            <td class="text-end pe-3">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn btn-outline-dark" title="Edit Slide">
                                        <i class="fa fa-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this hero slide?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger rounded-end" title="Delete Slide">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="fa-solid fa-images fs-1 text-muted mb-3 d-block"></i>
                                <h6 class="text-muted">No hero sliders found.</h6>
                                <a href="{{ route('admin.sliders.create') }}" class="btn btn-dark btn-sm mt-2">
                                    <i class="fa fa-plus me-1"></i> Create Your First Hero Slide
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($sliders->hasPages())
        <div class="card-footer bg-white py-3 d-flex justify-content-between align-items-center">
            <div class="small text-muted">
                Showing {{ $sliders->firstItem() ?? 0 }} to {{ $sliders->lastItem() ?? 0 }} of {{ $sliders->total() }} entries
            </div>
            <div>
                {{ $sliders->links() }}
            </div>
        </div>
    @endif
</div>
@endsection

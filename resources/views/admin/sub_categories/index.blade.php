@extends('admin.layouts.master')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-folder me-2"></i>Sub Categories</h5>
        <a href="{{ route('admin.sub-categories.create') }}" class="btn btn-primary btn-sm">
            <i class="fa fa-plus me-1"></i> Add Sub Category
        </a>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card-body bg-light border-bottom py-3">
        <form action="{{ route('admin.sub-categories.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="fa fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search subcategory..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-3">
                <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Parent Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="col-md-2">
                <div class="d-flex align-items-center">
                    <label class="form-label me-1 mb-0 text-nowrap small text-muted">Show:</label>
                    <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
            </div>

            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-secondary w-100"><i class="fa fa-filter me-1"></i> Filter</button>
                @if(request()->hasAny(['search', 'category_id', 'status', 'per_page']))
                    <a href="{{ route('admin.sub-categories.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters"><i class="fa fa-rotate"></i></a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        @if(session('success'))
            <div class="alert alert-success m-3">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th>Sub Category Name</th>
                        <th>Parent Category</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th class="text-end" style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subCategories as $subCategory)
                        <tr>
                            <td>{{ $loop->iteration + ($subCategories->currentPage() - 1) * $subCategories->perPage() }}</td>
                            <td class="fw-bold">{{ $subCategory->name }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $subCategory->category->name ?? 'N/A' }}</span>
                            </td>
                            <td><code>{{ $subCategory->slug }}</code></td>
                            <td>
                                @if($subCategory->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.sub-categories.edit', $subCategory->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.sub-categories.destroy', $subCategory->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this subcategory?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No sub categories match your filter criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($subCategories->hasPages())
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Showing {{ $subCategories->firstItem() ?? 0 }} to {{ $subCategories->lastItem() ?? 0 }} of {{ $subCategories->total() }} entries
            </div>
            <div>
                {{ $subCategories->links() }}
            </div>
        </div>
    @endif
</div>
@endsection

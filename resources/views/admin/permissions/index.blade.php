@extends('admin.layouts.master')

@section('title', 'Permission Management')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-key me-2 text-primary"></i>Permissions List</h5>
        @can('permission.create')
            <a href="{{ route('permissions.create') }}" class="btn btn-primary btn-sm px-3">
                <i class="fa fa-plus me-1"></i> Add Permission
            </a>
        @endcan
    </div>

    <!-- Filter Toolbar -->
    <div class="card-body bg-light border-bottom py-3">
        <form action="{{ route('permissions.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="fa fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search permission name (e.g. product.create, order.view)..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-3">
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

            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-secondary w-100"><i class="fa fa-filter me-1"></i> Filter</button>
                @if(request()->hasAny(['search', 'per_page']))
                    <a href="{{ route('permissions.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filters"><i class="fa fa-rotate"></i></a>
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
                        <th>Permission Key</th>
                        <th>Guard Name</th>
                        <th>Assigned Roles</th>
                        <th>Created Date</th>
                        <th class="text-end" style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permissions as $permission)
                        <tr>
                            <td>{{ $loop->iteration + ($permissions->currentPage() - 1) * $permissions->perPage() }}</td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace fs-6 px-2 py-1">
                                    {{ $permission->name }}
                                </span>
                            </td>
                            <td><code>{{ $permission->guard_name }}</code></td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @forelse($permission->roles as $role)
                                        <span class="badge bg-secondary">{{ $role->name }}</span>
                                    @empty
                                        <span class="text-muted small">Not assigned to any role</span>
                                    @endforelse
                                </div>
                            </td>
                            <td><small class="text-muted">{{ $permission->created_at->format('M d, Y') }}</small></td>
                            <td class="text-end">
                                <div class="btn-group">
                                    @can('permission.view')
                                        <a href="{{ route('permissions.show', $permission->id) }}" class="btn btn-sm btn-outline-info" title="View Details">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    @endcan

                                    @can('permission.edit')
                                        <a href="{{ route('permissions.edit', $permission->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Permission">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    @endcan

                                    @can('permission.delete')
                                        <form action="{{ route('permissions.destroy', $permission->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this permission?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Permission">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No permissions found matching criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($permissions->hasPages())
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Showing {{ $permissions->firstItem() ?? 0 }} to {{ $permissions->lastItem() ?? 0 }} of {{ $permissions->total() }} entries
            </div>
            <div>
                {{ $permissions->links() }}
            </div>
        </div>
    @endif
</div>
@endsection

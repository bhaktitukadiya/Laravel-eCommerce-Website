@extends('admin.layouts.master')

@section('title', 'Role & Permission Management')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-shield-halved me-2 text-primary"></i>Role Management</h5>
        @can('role.create')
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary btn-sm px-3">
                <i class="fa fa-plus me-1"></i> Add New Role
            </a>
        @endcan
    </div>

    <div class="card-body p-0">
        @if(session('success'))
            <div class="alert alert-success m-3">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger m-3">
                {{ session('error') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="roleTable">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th style="width: 180px;">Role Name</th>
                        <th>Assigned Permissions</th>
                        <th style="width: 140px;">Created Date</th>
                        <th class="text-end" style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <span class="fw-bold text-dark fs-6">{{ $role->name }}</span>
                                @if($role->name === 'Admin')
                                    <span class="badge bg-danger ms-1">System Admin</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @forelse($role->permissions as $perm)
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace small">
                                            {{ $perm->name }}
                                        </span>
                                    @empty
                                        <span class="text-muted small">No permissions assigned</span>
                                    @endforelse
                                </div>
                            </td>
                            <td><small class="text-muted">{{ $role->created_at->format('d M Y') }}</small></td>
                            <td class="text-end">
                                <div class="btn-group">
                                    @can('role.view')
                                        <a href="{{ route('admin.roles.show', $role->id) }}" class="btn btn-sm btn-outline-info" title="View Details">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    @endcan

                                    @can('role.edit')
                                        <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Role">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    @endcan

                                    @can('role.delete')
                                        @if($role->name !== 'Admin')
                                            <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" class="d-inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Role">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No roles found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('.delete-form').submit(function(e) {
        e.preventDefault();
        let form = this;
        Swal.fire({
            title: 'Delete Role?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Yes, Delete'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
@endpush

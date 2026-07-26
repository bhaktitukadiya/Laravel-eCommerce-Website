@extends('admin.layouts.master')

@section('title', 'Role Details')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-shield-halved me-2 text-primary"></i>Role Details: {{ $role->name }}</h5>
        <div>
            @can('role.edit')
                <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-primary btn-sm me-1">
                    <i class="fa fa-edit me-1"></i> Edit Role
                </a>
            @endcan
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa fa-arrow-left me-1"></i> Back to Roles
            </a>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="mb-4">
            <h6 class="text-muted text-uppercase small fw-bold">Role Name</h6>
            <div class="fs-5 fw-bold text-dark">{{ $role->name }}</div>
        </div>

        <div class="card bg-light border">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 font-weight-bold text-dark"><i class="fa fa-key me-2 text-primary"></i>Assigned Permissions ({{ $role->permissions->count() }})</h6>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-wrap gap-2">
                    @forelse($role->permissions as $perm)
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle p-2 font-monospace fs-6">
                            <i class="fa fa-check me-1"></i> {{ $perm->name }}
                        </span>
                    @empty
                        <span class="text-muted">No permissions assigned to this role.</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

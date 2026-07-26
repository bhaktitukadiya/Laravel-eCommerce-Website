@extends('admin.layouts.master')

@section('title', 'Permission Details')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-key me-2 text-primary"></i>Permission Details</h5>
        <div>
            @can('permission.edit')
                <a href="{{ route('permissions.edit', $permission->id) }}" class="btn btn-primary btn-sm me-1">
                    <i class="fa fa-edit me-1"></i> Edit Permission
                </a>
            @endcan
            <a href="{{ route('permissions.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa fa-arrow-left me-1"></i> Back to Permissions
            </a>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="p-3 bg-light rounded border">
                    <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem;">Permission Key</small>
                    <span class="badge bg-primary font-monospace fs-6 px-2 py-1 mt-1">{{ $permission->name }}</span>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 bg-light rounded border">
                    <small class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.7rem;">Guard Name</small>
                    <span class="font-monospace fw-bold text-dark mt-1 d-block">{{ $permission->guard_name }}</span>
                </div>
            </div>
        </div>

        <div class="card bg-light border">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 font-weight-bold text-dark"><i class="fa fa-shield-halved me-2 text-primary"></i>Roles Holding This Permission ({{ $permission->roles->count() }})</h6>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-wrap gap-2">
                    @forelse($permission->roles as $role)
                        <span class="badge bg-secondary p-2 fs-6">
                            <i class="fa fa-user-shield me-1"></i> {{ $role->name }}
                        </span>
                    @empty
                        <span class="text-muted small">No roles currently hold this permission.</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

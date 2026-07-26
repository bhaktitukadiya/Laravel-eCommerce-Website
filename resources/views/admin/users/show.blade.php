@extends('admin.layouts.master')

@section('title', 'System User Details')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-user me-2 text-primary"></i>System User Profile: {{ $user->name }}</h5>
        <div>
            @can('user.edit')
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary btn-sm me-1">
                    <i class="fa fa-edit me-1"></i> Edit User
                </a>
            @endcan
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa fa-arrow-left me-1"></i> Back to Users
            </a>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 mb-4 p-3 bg-light rounded border">
            <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold fs-3 shadow-sm" style="width: 60px; height: 60px;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h4 class="fw-bold text-dark mb-1">{{ $user->name }}</h4>
                <div class="d-flex align-items-center gap-3 text-muted small">
                    <span><i class="fa fa-envelope me-1"></i>{{ $user->email }}</span>
                    @if($user->phone)
                        <span><i class="fa fa-phone me-1"></i>{{ $user->phone }}</span>
                    @endif
                    <span><i class="fa fa-calendar me-1"></i>Created {{ $user->created_at->format('M d, Y') }}</span>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card border-0 bg-light p-3">
                    <h6 class="text-muted text-uppercase small fw-bold mb-2">Assigned Roles</h6>
                    <div>
                        @forelse($user->roles as $r)
                            <span class="badge bg-primary fs-6 me-1">{{ $r->name }}</span>
                        @empty
                            <span class="text-muted">No role assigned</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 bg-light p-3">
                    <h6 class="text-muted text-uppercase small fw-bold mb-2">Account Status</h6>
                    <div>
                        @if($user->status)
                            <span class="badge bg-success fs-6">Active</span>
                        @else
                            <span class="badge bg-danger fs-6">Inactive</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card bg-light border">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 font-weight-bold text-dark"><i class="fa fa-key me-2 text-primary"></i>Effective System Permissions</h6>
            </div>
            <div class="card-body p-3">
                <div class="d-flex flex-wrap gap-2">
                    @forelse($user->getAllPermissions() as $perm)
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace p-2 small">
                            <i class="fa fa-check me-1"></i> {{ $perm->name }}
                        </span>
                    @empty
                        <span class="text-muted">No explicit permissions granted.</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

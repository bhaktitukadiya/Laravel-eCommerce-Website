@extends('admin.layouts.master')

@section('title', 'Edit Role')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold text-dark"><i class="fa fa-edit me-2 text-primary"></i>Edit Role: {{ $role->name }}</h5>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left me-1"></i> Back to Roles
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="form-label font-weight-bold">Role Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $role->name) }}" required placeholder="e.g. Manager, Support, Staff">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Permissions Header -->
            <div class="card mb-4 bg-light border">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 font-weight-bold text-dark"><i class="fa fa-key me-2 text-primary"></i>Assign Permissions</h6>
                    <div class="d-flex gap-2">
                        <button type="button" id="checkAll" class="btn btn-sm btn-outline-primary"><i class="fa fa-check-double me-1"></i> Select All</button>
                        <button type="button" id="uncheckAll" class="btn btn-sm btn-outline-danger"><i class="fa fa-xmark me-1"></i> Deselect All</button>
                    </div>
                </div>
                <div class="card-body p-3">
                    <div class="row g-3">
                        @foreach($permissions as $permission)
                            <div class="col-md-4 col-lg-3">
                                <div class="form-check p-2 rounded border bg-white shadow-xs">
                                    <input
                                        type="checkbox"
                                        class="form-check-input permission-checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->name }}"
                                        id="perm_{{ $permission->id }}"
                                        {{ in_array($permission->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label font-monospace small fw-medium text-dark ms-1" for="perm_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @error('permissions')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary px-4">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa fa-save me-1"></i> Update Role
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('checkAll').onclick = function() {
    document.querySelectorAll('.permission-checkbox').forEach(function(el) {
        el.checked = true;
    });
};

document.getElementById('uncheckAll').onclick = function() {
    document.querySelectorAll('.permission-checkbox').forEach(function(el) {
        el.checked = false;
    });
};
</script>
@endpush

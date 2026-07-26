@extends('admin.layouts.master')

@section('content')

    <div class="container">

        <h3>Edit Role</h3>

        <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Role Name</label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $role->name) }}"
                       class="form-control">

                @error('name')
                <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="row">

                @foreach($permissions as $permission)

                    <div class="col-md-3 mb-2">

                        <div class="form-check">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="permissions[]"
                                value="{{ $permission->name }}"
                                id="permission{{ $permission->id }}"
                                {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>

                            <label class="form-check-label"
                                   for="permission{{ $permission->id }}">

                                {{ ucfirst($permission->name) }}

                            </label>

                        </div>

                    </div>

                @endforeach

            </div>

            <button class="btn btn-primary mt-3">
                Update Role
            </button>

            <a href="{{ route('admin.roles.index') }}"
               class="btn btn-secondary mt-3">
                Cancel
            </a>

        </form>

    </div>

@endsection

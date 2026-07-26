@extends('admin.layouts.master')

@section('title','Create Role')

@section('content')

    <div class="container-fluid">

        <div class="row">

            <div class="col-lg-12">

                <div class="card shadow">

                    <div class="card-header bg-primary text-white">

                        <div class="d-flex justify-content-between">

                            <h4 class="mb-0">

                                <i class="fas fa-user-plus"></i>

                                Create New Role

                            </h4>

                            <a href="{{ route('admin.roles.index') }}"
                               class="btn btn-light">

                                <i class="fas fa-arrow-left"></i>

                                Back

                            </a>

                        </div>

                    </div>

                    <div class="card-body">

                        <form action="{{ route('admin.roles.store') }}"
                              method="POST">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label">

                                    Role Name

                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}"
                                    placeholder="Enter Role Name">

                                @error('name')

                                <div class="invalid-feedback">

                                    {{ $message }}

                                </div>

                                @enderror

                            </div>

                            <hr>

                            <div class="mb-3">

                                <div class="d-flex justify-content-between">

                                    <h5>

                                        Permissions

                                    </h5>

                                    <div>

                                        <button
                                            type="button"
                                            id="checkAll"
                                            class="btn btn-success btn-sm">

                                            Select All

                                        </button>

                                        <button
                                            type="button"
                                            id="uncheckAll"
                                            class="btn btn-danger btn-sm">

                                            Unselect All

                                        </button>

                                    </div>

                                </div>

                            </div>

                            <div class="row">

                                @foreach($permissions as $permission)

                                    <div class="col-md-3 mb-2">

                                        <div class="form-check">

                                            <input
                                                type="checkbox"
                                                class="form-check-input permission"
                                                name="permissions[]"
                                                value="{{ $permission->name }}"
                                                id="{{ $permission->id }}"

                                                {{ in_array($permission->name, old('permissions',[])) ? 'checked' : '' }}

                                            >

                                            <label
                                                class="form-check-label"
                                                for="{{ $permission->id }}">

                                                {{ $permission->name }}

                                            </label>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                            @error('permissions')

                            <div class="text-danger mt-2">

                                {{ $message }}

                            </div>

                            @enderror

                            <hr>

                            <button
                                class="btn btn-primary">

                                <i class="fas fa-save"></i>

                                Save Role

                            </button>

                            <a href="{{ route('admin.roles.index') }}"
                               class="btn btn-secondary">

                                Cancel

                            </a>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection

@push('scripts')

    <script>

        document.getElementById('checkAll').onclick=function(){

            document.querySelectorAll('.permission').forEach(function(el){

                el.checked=true;

            });

        }

        document.getElementById('uncheckAll').onclick=function(){

            document.querySelectorAll('.permission').forEach(function(el){

                el.checked=false;

            });

        }

    </script>

@endpush

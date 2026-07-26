@extends('admin.layouts.master')

@section('title','Role Management')

@section('content')

    <div class="container-fluid">

        <div class="row">

            <div class="col-lg-12">

                <div class="card shadow">

                    <div class="card-header bg-primary text-white">

                        <div class="d-flex justify-content-between align-items-center">

                            <h4 class="mb-0">

                                <i class="fas fa-user-shield"></i>

                                Role Management

                            </h4>

                            @can('role.create')

                                <a href="{{ route('admin.roles.create') }}"
                                   class="btn btn-light">

                                    <i class="fas fa-plus"></i>

                                    Add Role

                                </a>

                            @endcan

                        </div>

                    </div>

                    <div class="card-body">

                        @if(session('success'))

                            <div class="alert alert-success">

                                {{ session('success') }}

                            </div>

                        @endif

                        @if(session('error'))

                            <div class="alert alert-danger">

                                {{ session('error') }}

                            </div>

                        @endif

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped"
                                   id="roleTable">

                                <thead>

                                <tr>

                                    <th width="60">#</th>

                                    <th>Role Name</th>

                                    <th>Permissions</th>

                                    <th width="180">Created</th>

                                    <th width="220">Action</th>

                                </tr>

                                </thead>

                                <tbody>

                                @foreach($roles as $role)

                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>

                                            <strong>

                                                {{ $role->name }}

                                            </strong>

                                        </td>

                                        <td>

                                            @foreach($role->permissions as $permission)

                                                <span class="badge bg-success mb-1">

                                                {{ $permission->name }}

                                            </span>

                                            @endforeach

                                        </td>

                                        <td>

                                            {{ $role->created_at->format('d M Y') }}

                                        </td>

                                        <td>

                                            <div class="btn-group">

                                                @can('role.view')

                                                    <a href="{{ route('admin.roles.show',$role->id) }}"
                                                       class="btn btn-info btn-sm">

                                                        <i class="fas fa-eye"></i>

                                                    </a>

                                                @endcan

                                                @can('role.edit')

                                                    <a href="{{ route('admin.roles.edit',$role->id) }}"
                                                       class="btn btn-warning btn-sm">

                                                        <i class="fas fa-edit"></i>

                                                    </a>

                                                @endcan

                                                @can('role.delete')

                                                    <form
                                                        action="{{ route('admin.roles.destroy',$role->id) }}"
                                                        method="POST"
                                                        class="delete-form">

                                                        @csrf

                                                        @method('DELETE')

                                                        <button
                                                            class="btn btn-danger btn-sm">

                                                            <i class="fas fa-trash"></i>

                                                        </button>

                                                    </form>

                                                @endcan

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection

@push('scripts')

    <script>

        $(document).ready(function(){

            $('#roleTable').DataTable({

                responsive:true,

                pageLength:10,

                ordering:true,

                searching:true

            });

        });

        $('.delete-form').submit(function(e){

            e.preventDefault();

            let form=this;

            Swal.fire({

                title:'Delete Role?',

                text:'This action cannot be undone.',

                icon:'warning',

                showCancelButton:true,

                confirmButtonColor:'#dc3545',

                confirmButtonText:'Delete'

            }).then((result)=>{

                if(result.isConfirmed){

                    form.submit();

                }

            });

        });

    </script>

@endpush

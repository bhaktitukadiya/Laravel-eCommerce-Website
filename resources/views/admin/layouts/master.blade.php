<!DOCTYPE html>
<html lang="en">
    <head>
        @include('admin.layouts.styles')
    </head>

    <body>
        <!-- CoreUI 5 Sidebar -->
        @include('admin.layouts.sidebar')

        <!-- CoreUI 5 Wrapper & Main Content -->
        <div class="wrapper d-flex flex-column min-vh-100 bg-light">
            <!-- Header Bar -->
            @include('admin.layouts.header')

            <!-- Body Container -->
            <div class="body flex-grow-1 px-4 py-2">
                <div class="container-fluid px-0">
                    @if(session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
                            <i class="fa fa-triangle-exclamation me-2 fs-5"></i>
                            <div>{{ session('warning') }}</div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
                            <i class="fa fa-circle-xmark me-2 fs-5"></i>
                            <div>{{ session('error') }}</div>
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @yield('content')
                </div>
            </div>

            <!-- Footer -->
            @include('admin.layouts.footer')
        </div>

        @include('admin.layouts.scripts')
    </body>
</html>

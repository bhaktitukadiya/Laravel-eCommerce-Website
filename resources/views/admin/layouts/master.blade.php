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
                    @yield('content')
                </div>
            </div>

            <!-- Footer -->
            @include('admin.layouts.footer')
        </div>

        @include('admin.layouts.scripts')
    </body>
</html>

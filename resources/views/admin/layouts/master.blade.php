<!DOCTYPE html>

<html>

    <head>
        @include('admin.layouts.styles')
    </head>

    <body>
        @include('admin.layouts.sidebar')

        <div class="content">
            @include('admin.layouts.header')

            <div class="container-fluid mt-4">
                @yield('content')
            </div>

            @include('admin.layouts.footer')
        </div>

        @include('admin.layouts.scripts')

    </body>
</html>

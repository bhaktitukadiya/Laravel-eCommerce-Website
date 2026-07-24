<nav class="navbar navbar-expand-lg bg-white shadow-sm">
    <div class="container-fluid">
        <button class="btn btn-primary" id="toggleSidebar">
            <i class="fa fa-bars"></i>
        </button>

        <div class="ms-auto">
            <span class="fw-bold">
                {{ Auth::user()->name }}
            </span>
        </div>
    </div>
</nav>

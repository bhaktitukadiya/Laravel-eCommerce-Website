<footer class="footer bg-white border-top py-3 px-4 mt-auto">
    <div class="container-fluid d-flex flex-column flex-md-row align-items-center justify-content-between small text-muted">
        <div>
            <span class="fw-bold text-dark">{{ \App\Models\SiteSetting::get('site_name', config('app.name', 'Laravel CoreUI Store')) }}</span> 
            {{ \App\Models\SiteSetting::get('footer_text', '© ' . date('Y') . ' All rights reserved.') }}
        </div>
        <div class="mt-2 mt-md-0">
            Powered by <a href="https://coreui.io" target="_blank" class="text-decoration-none fw-semibold text-primary">CoreUI 5</a>
        </div>
    </div>
</footer>

<header class="topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-soft btn-icon d-lg-none"
            onclick="document.getElementById('sidebar').classList.toggle('show')"><i class="bi bi-list"></i></button>
        <div>
            <h1 class="h4 fw-bold mb-1">@yield('page')</h1>
            <div class="text-muted small">@yield('description')</div>
        </div>
    </div>
    <div class="avatar">A</div>
</header>

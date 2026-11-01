<aside class="sidebar" id="sidebar">
    <div class="brand"><i class="bi bi-box-seam"></i> Katalog</div>
    <a href="/admin/dashboard" class="nav-link-x {{ request()->is('/admin/dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid"></i> Dashboard
    </a>

    <a href="/admin/products" class="nav-link-x {{ request()->is('/admin/products*') ? 'active' : '' }}">
        <i class="bi bi-bag"></i> Produk
    </a>

    <a href="/admin/categories" class="nav-link-x {{ request()->is('/admin/categories*') ? 'active' : '' }}">
        <i class="bi bi-tags"></i> Kategori
    </a>

    {{-- <a href="/admin/" class="nav-link-x {{ request()->is('/admin/') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Pengaturan
    </a> --}}
</aside>

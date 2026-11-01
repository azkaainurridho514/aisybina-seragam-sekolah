@php
    $hour = now()->format('H');
    $greeting =
        $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
@endphp

<section class="card-x welcome-banner mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
    <div>
        <h4 class="mb-1 fw-semibold">{{ $greeting }}, {{ auth()->user()->name ?? 'Admin' }} 👋</h4>
        <p class="mb-0 text-muted">
            Selamat datang kembali! Kelola produk dan kategori tokomu dari sini.
        </p>
        <small class="text-muted">
            <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}
        </small>
    </div>
    <div class="d-flex gap-2">
        <a href="/admin/products" class="btn btn-dark">
            <i class="bi bi-plus-lg me-1"></i> Tambah produk
        </a>
        <a href="/admin/categories" class="btn btn-outline-dark">
            <i class="bi bi-tags me-1"></i> Kategori
        </a>
    </div>
</section>

<section class="row g-4 mb-5">
    <div class="col-6 col-xl-3">
        <div class="card-x">
            <div class="stat-icon"><i class="bi bi-bag"></i></div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-label">Total produk</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card-x">
            <div class="stat-icon"><i class="bi bi-eye"></i></div>
            <div class="stat-value">{{ $stats['active'] }}</div>
            <div class="stat-label">Aktif</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card-x">
            <div class="stat-icon"><i class="bi bi-eye-slash"></i></div>
            <div class="stat-value">{{ $stats['inactive'] }}</div>
            <div class="stat-label">Nonaktif</div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card-x">
            <div class="stat-icon"><i class="bi bi-tags"></i></div>
            <div class="stat-value">{{ $stats['categories'] }}</div>
            <div class="stat-label">Kategori</div>
        </div>
    </div>
</section>

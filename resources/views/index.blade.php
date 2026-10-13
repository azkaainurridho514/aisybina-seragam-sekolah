@extends('layouts.main')
@section('main')
<main>
    <!-- Hero -->
    <section class="hero">
      <div class="container">
        <div class="row align-items-center g-4">
          <div class="col-lg-6" data-aos="fade-up">
            <h1>Seragam Sekolah Berkualitas untuk Kebutuhan Institusi Anda</h1>
            <p>Aisybina menyediakan seragam sekolah SD, SMP, SMA, seragam muslim, pramuka, dan olahraga dengan bahan nyaman dan jahitan rapi untuk kebutuhan sekolah maupun distributor.</p>
            <a href="#katalog" class="btn btn-accent">Lihat Produk</a>
          </div>
          <div class="col-lg-6" data-aos="fade-up">
            <div class="hero-image-wrapper">
              <img src="https://placehold.co/900x675/eef1f4/1b3a5c?text=Aisybina+Seragam+Sekolah" alt="Koleksi seragam sekolah Aisybina" loading="eager">
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Katalog -->
    <section id="katalog" class="py-5">
      <div class="container">
        <div class="section-heading" data-aos="fade-up">
          <h2>Katalog Produk</h2>
          <p>Pilih kategori, cari, dan urutkan produk sesuai kebutuhan Anda.</p>
        </div>

        <div class="catalog-controls">
          <div class="row g-2 align-items-center">
            <div class="col-md-3">
              <select id="categoryFilter" class="form-select" aria-label="Filter kategori">
                <!-- diisi via JavaScript -->
              </select>
            </div>
            <div class="col-md-3">
              <select id="sortSelect" class="form-select" aria-label="Urutkan produk">
                <option value="default">Default</option>
                <option value="newest">Terbaru</option>
                <option value="price-desc">Harga Termahal</option>
                <option value="price-asc">Harga Termurah</option>
              </select>
            </div>
            <div class="col-md-6">
              <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted-custom"></i></span>
                <input type="text" id="searchInput" class="form-control border-start-0" placeholder="Cari produk (nama, kategori, deskripsi)...">
              </div>
            </div>
          </div>
        </div>

        <p id="resultCount" class="result-count mb-3">Memuat produk...</p>

        <div id="productGrid" class="row g-3 g-lg-4"></div>

        <div id="emptyState" class="empty-state d-none">
          <i class="bi bi-search"></i>
          <h3>Produk tidak ditemukan</h3>
          <p>Coba gunakan kata kunci atau kategori lainnya.</p>
        </div>

        <nav aria-label="Navigasi halaman produk" class="mt-4">
          <ul class="pagination justify-content-center" id="pagination"></ul>
        </nav>
      </div>
    </section>

    <!-- Tentang Kami -->
    <section id="tentang" class="py-5 bg-body-tertiary" style="background-color: var(--color-bg-alt); border-top: 1px solid var(--color-border);">
      <div class="container">
        <div class="row g-4 align-items-center">
          <div class="col-lg-7" data-aos="fade-up">
            <h2 class="mb-3" style="font-size:1.5rem;">Tentang Aisybina</h2>
            <p class="text-muted-custom mb-0">Aisybina adalah penyedia seragam sekolah yang melayani kebutuhan sekolah, orang tua, dan distributor. Kami fokus pada kualitas bahan, kerapian jahitan, dan konsistensi ukuran untuk setiap produk yang kami sediakan.</p>
          </div>
          <div class="col-lg-5" data-aos="fade-up">
            <div class="d-flex gap-4">
              <div>
                <h3 class="mb-0" style="font-size:1.4rem; color:var(--color-accent);">14+</h3>
                <p class="text-muted-custom small mb-0">Jenis produk</p>
              </div>
              <div>
                <h3 class="mb-0" style="font-size:1.4rem; color:var(--color-accent);">6</h3>
                <p class="text-muted-custom small mb-0">Kategori seragam</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection
@push('stack')
  <script src="{{ asset("assets/js/data.js") }}"></script>
  <script src="{{ asset("assets/js/app.js") }}"></script>
@endpush
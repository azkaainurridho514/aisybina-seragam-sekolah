@extends('layouts.main')
@section('main')
    <main>
        <section class="hero">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-6" data-aos="fade-up">
                        <h1>{{ $master->header_slug }}</h1>
                        <p>{{ $master->description }}</p>
                        <a href="#katalog" class="btn btn-accent">Lihat Produk</a>
                    </div>
                    <div class="col-lg-6" data-aos="fade-up">
                        @if ($master->image_header)
                            <div class="hero-image-wrapper">
                                <img src="{{ asset($master->image_header) }}" alt="Koleksi seragam sekolah Aisybina"
                                    loading="eager">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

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
                                <option value="">Semua Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select id="sortSelect" class="form-select" aria-label="Urutkan produk">
                                <option value="latest">Terbaru</option>
                                <option value="price_desc">Harga Termahal</option>
                                <option value="price_asc">Harga Termurah</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i
                                        class="bi bi-search text-muted-custom"></i></span>
                                <input type="text" id="searchInput" class="form-control border-start-0"
                                    placeholder="Cari produk (nama, kategori, deskripsi)...">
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

        <section id="tentang" class="py-5 bg-body-tertiary"
            style="background-color: var(--color-bg-alt); border-top: 1px solid var(--color-border);">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7" data-aos="fade-up">
                        <h2 class="mb-3" style="font-size:1.5rem;">Tentang {{ $master->name }}</h2>
                        <p class="text-muted-custom mb-0">{{ $master->about_us }}</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
@push('scripts')
    <script src="{{ asset('assets/js/utils/currency.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
@endpush

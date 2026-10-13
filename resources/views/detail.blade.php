@extends('layouts.main')
@section('main')
      <main class="py-5">
    <div class="container" id="detailContent">
      <nav aria-label="breadcrumb" class="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
          <li class="breadcrumb-item"><a href="index.html#katalog">Produk</a></li>
          <li class="breadcrumb-item"><a href="#" id="breadcrumbCategory">Kategori</a></li>
          <li class="breadcrumb-item active" aria-current="page" id="breadcrumbProduct">Produk</li>
        </ol>
      </nav>

      <article>
        <div class="row g-4">
          <!-- Gallery -->
          <div class="col-lg-6">
            <div class="detail-gallery-main">
              <div id="detailImageCarousel" class="carousel slide" data-bs-touch="true">
                <div class="carousel-inner" id="detailCarouselInner"></div>
                <button class="carousel-control-prev d-none" type="button" id="detailCarouselPrev" data-bs-target="#detailImageCarousel" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next d-none" type="button" id="detailCarouselNext" data-bs-target="#detailImageCarousel" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
                <div class="carousel-indicators" id="detailCarouselIndicators"></div>
              </div>
            </div>
          </div>

          <!-- Info -->
          <div class="col-lg-6 detail-info">
            <span class="badge-category" id="productCategory">Kategori</span>
            <h1 id="productName">Nama Produk</h1>
            <div class="product-price" id="productPrice">Rp 0</div>

            <div class="product-description">
              <h2>Deskripsi Produk</h2>
              <p id="productDescription">Deskripsi produk...</p>
            </div>

            <button type="button" class="btn btn-accent" id="contactBtn">
              <i class="bi bi-whatsapp me-1"></i> Hubungi Kami
            </button>
            <a href="index.html#katalog" class="btn btn-outline-accent ms-2">Kembali ke Produk</a>
          </div>
        </div>
      </article>

      <!-- Related Products -->
      <section id="relatedSection" class="mt-5 pt-4">
        <div class="section-heading" data-aos="fade-up">
          <h2>Produk Lainnya</h2>
          <p>Rekomendasi produk lain yang mungkin Anda butuhkan.</p>
        </div>
        <div id="relatedGrid" class="row g-3 g-lg-4"></div>
      </section>
    </div>
  </main>
@endsection
@push('script')
  <script type="application/ld+json" id="productJsonLd">{}</script>
  <script type="application/ld+json" id="breadcrumbJsonLd">{}</script>
@endpush
@push('stack')
  <script src="{{ asset("assets/js/data.js") }}"></script>
  <script src="{{ asset("assets/js/app.js") }}"></script>
  <script src="{{ asset("assets/js/detail.js") }}"></script>
@endpush
@extends('layouts.main')
@section('main')
    <main class="py-5">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="/#katalog">Produk</a></li>
                    <li class="breadcrumb-item">{{ $product->category?->name }}</li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>

            @php
                $images = $product->images->map(fn($i) => asset($i->path))->all();
                if (!$images) {
                    $images = ['https://placehold.co/700x525/eef1f4/1b3a5c?text=No+Image'];
                }
            @endphp

            <article class="row g-4">
                <!-- Gallery -->
                <div class="col-lg-6">
                    <div class="detail-gallery-main">
                        <div id="detailImageCarousel" class="carousel slide" data-bs-touch="true">
                            <div class="carousel-inner">
                                @foreach ($images as $img)
                                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                        <img src="{{ $img }}"
                                            alt="{{ $product->name }} foto {{ $loop->iteration }}"
                                            onclick='openImagePreview(@json($images), {{ $loop->index }})'>
                                    </div>
                                @endforeach
                            </div>

                            @if (count($images) > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#detailImageCarousel"
                                    data-bs-slide="prev" aria-label="Sebelumnya">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#detailImageCarousel"
                                    data-bs-slide="next" aria-label="Berikutnya">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                </button>
                            @endif
                        </div>
                    </div>

                    @if (count($images) > 1)
                        <div class="detail-thumbs" id="detailThumbs">
                            @foreach ($images as $img)
                                <button type="button" class="detail-thumb {{ $loop->first ? 'active' : '' }}"
                                    data-bs-target="#detailImageCarousel" data-bs-slide-to="{{ $loop->index }}"
                                    aria-label="Gambar {{ $loop->iteration }}">
                                    <img src="{{ $img }}" alt="" draggable="false">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
                {{-- <div class="col-lg-6">
                    <div class="detail-gallery-main">
                        <div id="detailImageCarousel" class="carousel slide" data-bs-touch="true">
                            <div class="carousel-inner">
                                @foreach ($images as $img)
                                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                        <img src="{{ $img }}"
                                            alt="{{ $product->name }} foto {{ $loop->iteration }}"
                                            onclick='openImagePreview(@json($images), {{ $loop->index }})'>
                                    </div>
                                @endforeach
                            </div>
                            @if (count($images) > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#detailImageCarousel"
                                    data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#detailImageCarousel"
                                    data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                </button>
                                <div class="carousel-indicators">
                                    @foreach ($images as $img)
                                        <button type="button" data-bs-target="#detailImageCarousel"
                                            data-bs-slide-to="{{ $loop->index }}"
                                            class="{{ $loop->first ? 'active' : '' }}"
                                            aria-label="Gambar {{ $loop->iteration }}"></button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div> --}}

                <!-- Info -->
                <div class="col-lg-6 detail-info">
                    <span class="badge-category">{{ $product->category?->name }}</span>
                    <h1>{{ $product->name }}</h1>
                    <div class="product-price">{{ rupiah($product->price) }}</div>

                    <div class="product-description">
                        <h2>Deskripsi Produk</h2>
                        <p>{!! nl2br(e($product->description)) !!}</p>
                    </div>

                    {{-- Opsi: tiap grup pilih 1 --}}
                    @foreach ($product->options as $option)
                        <div class="option-group mb-3">
                            <b class="d-block mb-1">{{ $option->name }}</b>
                            @foreach ($option->items as $item)
                                <input type="radio" class="btn-check option-item" name="opt_{{ $option->id }}"
                                    id="opt-{{ $item->id }}" value="{{ $item->id }}"
                                    data-label="{{ $option->name }}: {{ $item->name }}">
                                <label class="btn btn-outline-accent btn-sm"
                                    for="opt-{{ $item->id }}">{{ $item->name }}</label>
                            @endforeach
                        </div>
                    @endforeach

                    {{-- Jumlah --}}
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <b>Jumlah</b>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="qty-minus">-</button>
                        <span id="qty" class="px-2">1</span>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="qty-plus">+</button>
                    </div>

                    @if ($product->is_active)
                        <button type="button" class="btn btn-accent" id="btn-wa">
                            <i class="bi bi-whatsapp me-1"></i> Beli Sekarang via WA
                        </button>
                        <button type="button" class="btn btn-outline-accent" id="btn-cart">
                            <i class="bi bi-cart-plus me-1"></i> Tambah ke Keranjang
                        </button>
                    @else
                        <div class="alert alert-secondary">Produk ini sedang tidak tersedia.</div>
                    @endif
                </div>
            </article>

            <!-- Produk lain -->
            @if ($related->isNotEmpty())
                <section class="mt-5 pt-4">
                    <div class="section-heading">
                        <h2>Produk Lainnya</h2>
                        <p>Rekomendasi produk lain yang mungkin Anda butuhkan.</p>
                    </div>
                    <div id="relatedGrid" class="row g-3 g-lg-4"></div>
                </section>
            @endif
        </div>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/utils/currency.js') }}"></script>
    <script>
        const product = {
            id: @json($product->id),
            name: @json($product->name),
            price: {{ (int) $product->price }},
            image: @json($images[0])
        };
        const related = @json($related);
    </script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    <script src="{{ asset('assets/js/detail.js') }}"></script>

    <script>
        (() => {
            const carousel = document.getElementById('detailImageCarousel');
            const list = document.getElementById('detailThumbs');
            if (!carousel || !list) return;

            const thumbs = list.querySelectorAll('.detail-thumb');

            // tandai foto aktif dan geser ke tengah
            carousel.addEventListener('slide.bs.carousel', (e) => {
                thumbs.forEach((t, i) => t.classList.toggle('active', i === e.to));
                const t = thumbs[e.to];
                list.scrollTo({
                    left: t.offsetLeft - (list.clientWidth - t.offsetWidth) / 2,
                    behavior: 'smooth'
                });
            });

            // geser pakai mouse (di HP sudah otomatis bisa swipe)
            let down = false,
                moved = false,
                startX = 0,
                startScroll = 0;

            list.addEventListener('mousedown', (e) => {
                down = true;
                moved = false;
                startX = e.pageX;
                startScroll = list.scrollLeft;
            });
            window.addEventListener('mousemove', (e) => {
                if (!down) return;
                const dx = e.pageX - startX;
                if (Math.abs(dx) > 5) {
                    moved = true;
                    list.classList.add('dragging');
                }
                list.scrollLeft = startScroll - dx;
            });
            window.addEventListener('mouseup', () => {
                down = false;
                list.classList.remove('dragging');
            });
            // habis digeser, jangan dianggap klik
            list.addEventListener('click', (e) => {
                if (moved) {
                    e.preventDefault();
                    e.stopPropagation();
                    moved = false;
                }
            }, true);
        })();
    </script>
@endpush

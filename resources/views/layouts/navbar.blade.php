<header>
    <nav class="navbar navbar-expand-lg site-navbar fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">{{ $master->name }}</a>
            <div class="d-flex align-items-center gap-2 ms-auto ms-lg-2 order-lg-3">
                <a href="/checkout" class="btn btn-outline-accent btn-sm position-relative" aria-label="Keranjang">
                    <i class="bi bi-cart3"></i>
                    <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">0</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse order-lg-2" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Beranda</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="/#katalog">Produk</a></li>
                    <li class="nav-item"><a class="nav-link" href="/#tentang">Tentang Kami</a></li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-accent btn-sm" href="https://wa.me/6281234567890" target="_blank" rel="noopener">Hubungi Kami</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
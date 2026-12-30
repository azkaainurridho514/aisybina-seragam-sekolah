<footer class="site-footer mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5>{{ $master->name }}</h5>
                <p>{{ $master->footer_slug }}</p>
            </div>
            <div class="col-md-4">
                <h5>Navigasi</h5>
                <p><a href="/">Beranda</a></p>
                <p><a href="/#katalog">Produk</a></p>
                <p><a href="/#tentang">Tentang Kami</a></p>
            </div>
            @php
                $wa = preg_replace('/\D/', '', $master->whatsapp ?? '');
                if (str_starts_with($wa, '0')) {
                    $wa = '62' . substr($wa, 1);
                }
            @endphp

            <div class="col-md-4">
                <h5 class="fw-bold mb-3">Hubungi Kami</h5>

                <ul class="list-unstyled contact-list row g-2">
                    @if ($master->whatsapp)
                        <li class="col-12 col-sm-6">
                            <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener"
                                class="contact-item">
                                <span class="contact-icon bg-success"><i class="bi bi-whatsapp"></i></span>
                                <span>
                                    <small class="d-block text-muted">WhatsApp</small>
                                    {{ $master->whatsapp }}
                                </span>
                            </a>
                        </li>
                    @endif

                    {{-- @if ($master->shopee)
                    <li class="col-12 col-sm-6">
                        <a href="{{ $master->shopee }}" target="_blank" rel="noopener" class="contact-item">
                            <span class="contact-icon" style="background:#ee4d2d"><i class="bi bi-bag-heart-fill"></i></span>
                            <span>
                                <small class="d-block text-muted">Shopee</small>
                                Belanja di Shopee
                            </span>
                        </a>
                    </li>
                @endif

                @if ($master->tiktok)
                    <li class="col-12 col-sm-6">
                        <a href="{{ $master->tiktok }}" target="_blank" rel="noopener" class="contact-item">
                            <span class="contact-icon bg-dark"><i class="bi bi-tiktok"></i></span>
                            <span>
                                <small class="d-block text-muted">TikTok</small>
                                Ikuti di TikTok
                            </span>
                        </a>
                    </li>
                @endif

                @if ($master->facebook)
                    <li class="col-12 col-sm-6">
                        <a href="{{ $master->facebook }}" target="_blank" rel="noopener" class="contact-item">
                            <span class="contact-icon bg-primary"><i class="bi bi-facebook"></i></span>
                            <span>
                                <small class="d-block text-muted">Facebook</small>
                                Kunjungi Facebook
                            </span>
                        </a>
                    </li>
                @endif --}}

                    @if ($master->address)
                        @php
                            $mapQuery =
                                trim($master->address) .
                                ', Tegal Gubug Lor, Arjawinangun, Cirebon, West Java, Indonesia';
                        @endphp

                        <li class="col-12">
                            <a {{-- href="https://www.google.com/maps/search/?api=1&query={{ urlencode($mapQuery) }}"
                        target="_blank" rel="noopener"  --}} class="contact-item">
                                <span class="contact-icon bg-danger"><i class="bi bi-geo-alt-fill"></i></span>
                                <span>
                                    <small class="d-block text-muted">Alamat</small>
                                    {{ $master->address }}
                                </span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="footer-bottom text-center">
            &copy; 2026 {{ $master->name }}. Seluruh hak cipta dilindungi.
        </div>
    </div>
</footer>

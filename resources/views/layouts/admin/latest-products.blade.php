<div class="card-x h-100">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0 fw-semibold">Produk terbaru</h6>
        <a href="/admin/products" class="small text-decoration-none">Lihat semua</a>
    </div>

    @forelse ($latestProducts as $product)
        <div class="d-flex align-items-center justify-content-between py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
            <div>
                <div class="fw-medium">{{ $product->name }}</div>
                <small class="text-muted">{{ $product->category->name ?? 'Tanpa kategori' }}</small>
            </div>
            <div class="text-end">
                <div class="fw-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                @if ($product->is_active)
                    <span class="badge text-bg-success">Aktif</span>
                @else
                    <span class="badge text-bg-secondary">Nonaktif</span>
                @endif
            </div>
        </div>
    @empty
        <div class="text-center text-muted py-5">
            <i class="bi bi-bag fs-1 d-block mb-2"></i>
            Belum ada produk.
        </div>
    @endforelse
</div>

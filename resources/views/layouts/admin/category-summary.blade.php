<div class="card-x h-100">
    <h6 class="fw-semibold mb-3">Produk per kategori</h6>

    @forelse ($categories as $category)
        @php
            $percent = $total > 0 ? round(($category->products_count / $total) * 100) : 0;
        @endphp
        <div class="mb-3">
            <div class="d-flex justify-content-between small mb-1">
                <span>{{ $category->name }}</span>
                <span class="text-muted">{{ $category->products_count }} produk</span>
            </div>
            <div class="progress" style="height: 6px;">
                <div class="progress-bar bg-dark" style="width: {{ $percent }}%"></div>
            </div>
        </div>
    @empty
        <div class="text-center text-muted py-5">
            <i class="bi bi-tags fs-1 d-block mb-2"></i>
            Belum ada kategori.
        </div>
    @endforelse
</div>

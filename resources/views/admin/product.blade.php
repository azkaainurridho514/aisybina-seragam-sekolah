@extends('layouts.admin.main')
@section('title', 'Product')
@section('page', 'Product')
@section('description', 'Kelola semua produk di katalog')
@section('main')
    <section class="card-x" id="productPage" data-url="{{ route('admin.products.index') }}">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <form id="searchForm" class="search w-100" role="search" autocomplete="off">
                <input type="search" id="searchInput" class="form-control"
                    placeholder="Cari produk atau kategori lalu tekan Enter">
            </form>
            <button type="button" class="btn btn-primary px-4" id="btnAdd">
                <i class="bi bi-plus-lg me-2"></i>Tambah produk
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-x">
                <thead>
                    <tr>
                        <th style="width:72px">Foto</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody id="productRows">
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">Memuat data…</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
            <small class="text-muted" id="pageInfo"></small>
            <nav aria-label="Halaman">
                <ul class="pagination mb-0" id="pagination"></ul>
            </nav>
        </div>
    </section>

    <div class="modal fade" id="formModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" id="productForm" enctype="multipart/form-data" novalidate>

                <input type="hidden" name="_method" id="methodField" value="PUT" disabled>

                <div class="modal-header">
                    <h2 class="h5 fw-bold mb-0" id="modalTitle">Tambah produk</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-4">
                        <label class="form-label">Nama produk</label>
                        <input type="text" name="name" maxlength="150" class="form-control" required>
                        <div class="invalid-feedback">Nama produk wajib diisi.</div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label class="form-label">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <option value="" disabled selected>Pilih kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">Kategori wajib dipilih.</div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" name="price" min="0" step="any" class="form-control"
                                required>
                            <div class="invalid-feedback">Harga wajib diisi.</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" rows="3" class="form-control"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label d-flex justify-content-between">Foto
                            <small class="text-muted fw-normal" id="photoCount"></small>
                        </label>
                        <div class="dropzone" id="dropzone" tabindex="0" role="button">
                            <i class="bi bi-cloud-arrow-up d-block mb-2"></i>
                            <div class="fw-medium">Pilih atau tarik foto ke sini</div>
                            <small class="text-muted">Maksimal 10 foto, 2 MB per foto. Foto pertama menjadi foto
                                utama.</small>
                        </div>
                        <input type="file" name="images[]" id="photoInput" accept="image/*" multiple hidden>
                        <div id="keepFields"></div>
                        <div class="photo-grid" id="photoGrid"></div>
                    </div>

                    <div class="form-check form-switch mt-4">
                        <input type="hidden" name="is_active" value="0">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive"
                            checked>
                        <label class="form-check-label" for="isActive">Tampilkan di katalog</label>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-soft px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>


@endsection

@push('script')
    <script src="{{ asset('assets/js/product-admin.js') }}"></script>
@endpush

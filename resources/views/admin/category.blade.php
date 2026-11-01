@extends('layouts.admin.main')
@section('title', 'Category')
@section('page', 'Category')
@section('description', 'Kelola semua kategori di katalog')
@section('main')

    <section class="card-x" id="categoryPage" data-url="{{ route('admin.categories.index') }}">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <form id="searchForm" class="search w-100" role="search" autocomplete="off">
                <input type="search" id="searchInput" class="form-control" placeholder="Cari kategori lalu tekan Enter">
            </form>
            <button type="button" class="btn btn-primary px-4" id="btnAdd">
                <i class="bi bi-plus-lg me-2"></i>Tambah kategori
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-x">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jumlah produk</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody id="categoryRows">
                    <tr>
                        <td colspan="3" class="text-center text-muted py-5">Memuat data…</td>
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
            <form class="modal-content" id="categoryForm" novalidate>

                <input type="hidden" name="_method" id="methodField" value="PUT" disabled>

                <div class="modal-header">
                    <h2 class="h5 fw-bold mb-0" id="modalTitle">Tambah kategori</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label" for="categoryName">Nama kategori</label>
                    <input type="text" id="categoryName" name="name" maxlength="255" class="form-control" required>
                    <div class="invalid-feedback">Nama kategori wajib diisi.</div>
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
    <script src="{{ asset('assets/js/category-admin.js') }}"></script>
@endpush

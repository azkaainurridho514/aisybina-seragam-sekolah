<div class="modal fade" id="formModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" id="productForm" method="POST" action="#" enctype="multipart/form-data" novalidate>

            <input type="hidden" name="_method" id="methodField" value="PUT" disabled>

            <div class="modal-header">
                <h2 class="h5 fw-bold mb-0" id="modalTitle">Tambah produk</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <div class="mb-4">
                    <label class="form-label">Nama produk</label>
                    <input type="text" name="name" class="form-control" required>
                    <div class="invalid-feedback">Nama produk wajib diisi.</div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-select" required>
                            <option>Outdoor Furniture</option>
                            <option>Indoor Furniture</option>
                            <option>Home Decor</option>
                            <option>Kitchenware</option>
                            <option>Wooden Crafts</option>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="price" min="0" class="form-control" required>
                        <div class="invalid-feedback">Harga wajib diisi.</div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-control"></textarea>
                </div>

                <div class="mb-2">
                    <label class="form-label d-flex justify-content-between">Foto <small class="text-muted fw-normal"
                            id="photoCount"></small></label>
                    <div class="dropzone" id="dropzone" tabindex="0" role="button">
                        <i class="bi bi-cloud-arrow-up d-block mb-2"></i>
                        <div class="fw-medium">Pilih atau tarik foto ke sini</div>
                        <small class="text-muted">Bisa lebih dari satu. Foto pertama menjadi foto utama.</small>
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

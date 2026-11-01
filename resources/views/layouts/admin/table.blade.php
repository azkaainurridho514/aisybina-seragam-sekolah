  <section class="card-x">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
          <form method="GET" action="#" class="search w-100">
              <input type="search" name="q" class="form-control" placeholder="Cari produk lalu tekan Enter">
          </form>
          <button type="button" class="btn btn-primary px-4" data-open-form data-title="Tambah produk"
              data-action="/admin/products">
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
              <tbody>

                  <tr>
                      <td><img class="thumb" src="https://picsum.photos/seed/bench-1/200/200" alt="">
                      </td>
                      <td class="fw-semibold">Teak Garden Bench<small class="text-muted fw-normal d-block mt-1"><i
                                  class="bi bi-images me-1"></i>3 foto</small></td>
                      <td class="text-muted">Outdoor Furniture</td>
                      <td>Rp 2.200.000</td>
                      <td><span class="badge-x badge-on">Aktif</span></td>
                      <td class="text-end">
                          <button type="button" class="btn btn-soft btn-icon me-1" title="Edit" data-open-form
                              data-title="Edit produk" data-action="/admin/products/1" data-method="PUT"
                              data-name="Teak Garden Bench" data-category="Outdoor Furniture" data-price="2200000"
                              data-description="Bangku taman dari kayu jati." data-active="1"
                              data-images="https://picsum.photos/seed/bench-1/200/200,https://picsum.photos/seed/bench-2/200/200,https://picsum.photos/seed/bench-3/200/200">
                              <i class="bi bi-pencil"></i>
                          </button>
                          <form method="POST" action="/admin/products/1" class="d-inline form-delete"
                              data-name="Teak Garden Bench">
                              <!-- @csrf @method('DELETE') -->
                              <button type="submit" class="btn btn-soft btn-icon text-danger" title="Hapus"><i
                                      class="bi bi-trash"></i></button>
                          </form>
                      </td>
                  </tr>

                  <tr>
                      <td><img class="thumb" src="https://picsum.photos/seed/clock-1/200/200" alt="">
                      </td>
                      <td class="fw-semibold">Wooden Wall Clock<small class="text-muted fw-normal d-block mt-1"><i
                                  class="bi bi-images me-1"></i>4
                              foto</small></td>
                      <td class="text-muted">Home Decor</td>
                      <td>Rp 450.000</td>
                      <td><span class="badge-x badge-on">Aktif</span></td>
                      <td class="text-end">
                          <button type="button" class="btn btn-soft btn-icon me-1" title="Edit" data-open-form
                              data-title="Edit produk" data-action="/admin/products/2" data-method="PUT"
                              data-name="Wooden Wall Clock" data-category="Home Decor" data-price="450000"
                              data-description="Jam dinding kayu handmade." data-active="1"
                              data-images="https://picsum.photos/seed/clock-1/200/200,https://picsum.photos/seed/clock-2/200/200,https://picsum.photos/seed/clock-3/200/200,https://picsum.photos/seed/clock-4/200/200">
                              <i class="bi bi-pencil"></i>
                          </button>
                          <form method="POST" action="/admin/products/2" class="d-inline form-delete"
                              data-name="Wooden Wall Clock">
                              <button type="submit" class="btn btn-soft btn-icon text-danger" title="Hapus"><i
                                      class="bi bi-trash"></i></button>
                          </form>
                      </td>
                  </tr>

                  <tr>
                      <td><img class="thumb" src="https://picsum.photos/seed/board-1/200/200" alt="">
                      </td>
                      <td class="fw-semibold">Teak Cutting Board<small class="text-muted fw-normal d-block mt-1"><i
                                  class="bi bi-images me-1"></i>3
                              foto</small></td>
                      <td class="text-muted">Kitchenware</td>
                      <td>Rp 250.000</td>
                      <td><span class="badge-x badge-off">Nonaktif</span></td>
                      <td class="text-end">
                          <button type="button" class="btn btn-soft btn-icon me-1" title="Edit" data-open-form
                              data-title="Edit produk" data-action="/admin/products/3" data-method="PUT"
                              data-name="Teak Cutting Board" data-category="Kitchenware" data-price="250000"
                              data-description="Talenan jati tebal." data-active="0"
                              data-images="https://picsum.photos/seed/board-1/200/200,https://picsum.photos/seed/board-2/200/200,https://picsum.photos/seed/board-3/200/200">
                              <i class="bi bi-pencil"></i>
                          </button>
                          <form method="POST" action="/admin/products/3" class="d-inline form-delete"
                              data-name="Teak Cutting Board">
                              <button type="submit" class="btn btn-soft btn-icon text-danger" title="Hapus"><i
                                      class="bi bi-trash"></i></button>
                          </form>
                      </td>
                  </tr>

                  <tr>
                      <td><img class="thumb" src="https://picsum.photos/seed/bed-1/200/200" alt="">
                      </td>
                      <td class="fw-semibold">Solid Wood Bed Frame<small class="text-muted fw-normal d-block mt-1"><i
                                  class="bi bi-images me-1"></i>5
                              foto</small></td>
                      <td class="text-muted">Indoor Furniture</td>
                      <td>Rp 6.500.000</td>
                      <td><span class="badge-x badge-on">Aktif</span></td>
                      <td class="text-end">
                          <button type="button" class="btn btn-soft btn-icon me-1" title="Edit" data-open-form
                              data-title="Edit produk" data-action="/admin/products/4" data-method="PUT"
                              data-name="Solid Wood Bed Frame" data-category="Indoor Furniture" data-price="6500000"
                              data-description="Rangka tempat tidur kayu solid." data-active="1"
                              data-images="https://picsum.photos/seed/bed-1/200/200,https://picsum.photos/seed/bed-2/200/200,https://picsum.photos/seed/bed-3/200/200,https://picsum.photos/seed/bed-4/200/200,https://picsum.photos/seed/bed-5/200/200">
                              <i class="bi bi-pencil"></i>
                          </button>
                          <form method="POST" action="/admin/products/4" class="d-inline form-delete"
                              data-name="Solid Wood Bed Frame">
                              <button type="submit" class="btn btn-soft btn-icon text-danger" title="Hapus"><i
                                      class="bi bi-trash"></i></button>
                          </form>
                      </td>
                  </tr>

                  <tr>
                      <td><img class="thumb" src="https://picsum.photos/seed/box-1/200/200" alt="">
                      </td>
                      <td class="fw-semibold">Wooden Jewelry Box<small class="text-muted fw-normal d-block mt-1"><i
                                  class="bi bi-images me-1"></i>3
                              foto</small></td>
                      <td class="text-muted">Wooden Crafts</td>
                      <td>Rp 420.000</td>
                      <td><span class="badge-x badge-on">Aktif</span></td>
                      <td class="text-end">
                          <button type="button" class="btn btn-soft btn-icon me-1" title="Edit" data-open-form
                              data-title="Edit produk" data-action="/admin/products/5" data-method="PUT"
                              data-name="Wooden Jewelry Box" data-category="Wooden Crafts" data-price="420000"
                              data-description="Kotak perhiasan ukir." data-active="1"
                              data-images="https://picsum.photos/seed/box-1/200/200,https://picsum.photos/seed/box-2/200/200,https://picsum.photos/seed/box-3/200/200">
                              <i class="bi bi-pencil"></i>
                          </button>
                          <form method="POST" action="/admin/products/5" class="d-inline form-delete"
                              data-name="Wooden Jewelry Box">
                              <button type="submit" class="btn btn-soft btn-icon text-danger" title="Hapus"><i
                                      class="bi bi-trash"></i></button>
                          </form>
                      </td>
                  </tr>


              </tbody>
          </table>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
          <small class="text-muted">Menampilkan 1–5 dari 23 produk</small>
          <nav aria-label="Halaman">
              <ul class="pagination">
                  <li class="page-item disabled"><a class="page-link" href="#"><i
                              class="bi bi-chevron-left"></i></a></li>
                  <li class="page-item active"><a class="page-link" href="#">1</a></li>
                  <li class="page-item"><a class="page-link" href="#">2</a></li>
                  <li class="page-item"><a class="page-link" href="#">3</a></li>
                  <li class="page-item"><a class="page-link" href="#">4</a></li>
                  <li class="page-item"><a class="page-link" href="#"><i class="bi bi-chevron-right"></i></a>
                  </li>
              </ul>
          </nav>
      </div>
  </section>

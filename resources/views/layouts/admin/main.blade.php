<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Katalog</title>
<!-- <meta name="csrf-token" content="{{ csrf_token() }}"> -->

<!-- ============ VENDOR (layouts/admin.blade.php) ============ -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- ============ CSS (public/css/admin.css) ============ -->
<style>
:root{
  --primary:#142C47; --primary-hover:#0d1f33; --primary-soft:#eef2f7;
  --ink:#1b2430; --muted:#7a8696; --line:#edf0f4; --bg:#fafbfc; --radius:14px;
  --bs-primary:#142C47; --bs-primary-rgb:20,44,71; --bs-body-font-family:'Plus Jakarta Sans',system-ui,sans-serif;
  --bs-body-color:var(--ink); --bs-body-bg:var(--bg);
}
.btn-primary{--bs-btn-bg:var(--primary);--bs-btn-border-color:var(--primary);--bs-btn-hover-bg:var(--primary-hover);--bs-btn-hover-border-color:var(--primary-hover);--bs-btn-active-bg:var(--primary-hover);--bs-btn-active-border-color:var(--primary-hover)}
.btn-soft{background:var(--primary-soft);color:var(--primary);border:0}
.btn-soft:hover{background:#e0e7f0;color:var(--primary)}
.form-control:focus,.form-select:focus,.form-check-input:focus{border-color:var(--primary);box-shadow:0 0 0 .2rem rgba(20,44,71,.12)}
.form-check-input:checked{background-color:var(--primary);border-color:var(--primary)}

.sidebar{position:fixed;inset:0 auto 0 0;width:248px;background:#fff;border-right:1px solid var(--line);padding:28px 20px;z-index:1030;transition:transform .25s}
.brand{font-weight:700;font-size:1.15rem;color:var(--primary);padding:0 12px 28px;display:flex;align-items:center;gap:10px}
.brand i{width:34px;height:34px;border-radius:10px;background:var(--primary);color:#fff;display:grid;place-items:center;font-size:1rem}
.nav-link-x{display:flex;align-items:center;gap:12px;padding:11px 14px;border-radius:10px;color:var(--muted);text-decoration:none;font-weight:500;font-size:.92rem;margin-bottom:4px}
.nav-link-x:hover{background:var(--primary-soft);color:var(--primary)}
.nav-link-x.active{background:var(--primary);color:#fff}
.main{margin-left:248px;padding:40px 48px 64px}
.topbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:40px}
.avatar{width:40px;height:40px;border-radius:50%;background:var(--primary-soft);color:var(--primary);display:grid;place-items:center;font-weight:600}
@media(max-width:991px){.sidebar{transform:translateX(-100%)}.sidebar.show{transform:none}.main{margin-left:0;padding:24px 18px 48px}}

.card-x{background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:28px}
.stat-icon{width:44px;height:44px;border-radius:12px;background:var(--primary-soft);color:var(--primary);display:grid;place-items:center;font-size:1.2rem}
.stat-value{font-size:1.7rem;font-weight:700;line-height:1.1;margin:18px 0 4px}
.stat-label{color:var(--muted);font-size:.85rem}

.table-x{margin:0}
.table-x thead th{color:var(--muted);font-weight:500;font-size:.8rem;border-bottom:1px solid var(--line);padding:14px 12px;background:transparent}
.table-x tbody td{padding:18px 12px;border-bottom:1px solid var(--line);vertical-align:middle;font-size:.92rem}
.table-x tbody tr:last-child td{border-bottom:0}
.thumb{width:48px;height:48px;border-radius:10px;object-fit:cover;background:var(--primary-soft)}
.badge-x{padding:6px 12px;border-radius:20px;font-weight:500;font-size:.78rem}
.badge-on{background:#e8f6ef;color:#1b7a4b}.badge-off{background:#f1f3f6;color:var(--muted)}
.btn-icon{width:36px;height:36px;padding:0;display:inline-grid;place-items:center;border-radius:10px}
.search{max-width:280px}

.pagination{--bs-pagination-color:var(--muted);--bs-pagination-hover-color:var(--primary);--bs-pagination-hover-bg:var(--primary-soft);--bs-pagination-active-bg:var(--primary);--bs-pagination-active-border-color:var(--primary);--bs-pagination-border-width:0;--bs-pagination-focus-box-shadow:none;gap:4px;margin:0}
.page-link{border-radius:10px!important;min-width:38px;text-align:center}

.modal-content{border:0;border-radius:var(--radius);padding:12px}
.modal-header,.modal-footer{border:0;padding:20px 24px}
.modal-body{padding:8px 24px 16px}
.form-label{font-weight:500;font-size:.85rem;margin-bottom:8px}
.form-control,.form-select{padding:11px 14px;border-color:#e3e8ee;border-radius:10px}

.dropzone{border:1.5px dashed #cfd7e2;border-radius:12px;padding:24px;text-align:center;cursor:pointer;transition:.15s}
.dropzone i{font-size:1.8rem;color:var(--primary)}
.dropzone:hover,.dropzone:focus-visible,.dropzone.drag{border-color:var(--primary);background:var(--primary-soft);outline:0}
.photo-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(84px,1fr));gap:12px;margin-top:16px}
.photo{position:relative;aspect-ratio:1;border-radius:10px;overflow:hidden;background:var(--primary-soft)}
.photo img{width:100%;height:100%;object-fit:cover}
.photo-remove{position:absolute;top:6px;right:6px;width:24px;height:24px;border:0;border-radius:50%;background:rgba(20,44,71,.85);color:#fff;display:grid;place-items:center;font-size:.65rem}
.photo-cover{position:absolute;left:6px;bottom:6px;background:#fff;color:var(--primary);font-size:.68rem;font-weight:600;padding:2px 8px;border-radius:20px}
</style>
</head>

<!-- Blade: <body @if(session('success')) data-flash="{{ session('success') }}" @endif> -->
<body data-flash="Produk berhasil disimpan">

<!-- ============ PARTIAL: sidebar (partials/sidebar.blade.php) ============ -->
<aside class="sidebar" id="sidebar">
  <div class="brand"><i class="bi bi-box-seam"></i> Katalog</div>
  <a href="#" class="nav-link-x"><i class="bi bi-grid"></i> Dashboard</a>
  <a href="#" class="nav-link-x active"><i class="bi bi-bag"></i> Produk</a>
  <a href="#" class="nav-link-x"><i class="bi bi-tags"></i> Kategori</a>
  <a href="#" class="nav-link-x"><i class="bi bi-gear"></i> Pengaturan</a>
</aside>

<div class="main">

  <!-- ============ PARTIAL: topbar (partials/topbar.blade.php) ============ -->
  <header class="topbar">
    <div class="d-flex align-items-center gap-3">
      <button class="btn btn-soft btn-icon d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('show')"><i class="bi bi-list"></i></button>
      <div>
        <h1 class="h4 fw-bold mb-1">Produk</h1>
        <div class="text-muted small">Kelola semua produk di katalog</div>
      </div>
    </div>
    <div class="avatar">A</div>
  </header>

  <!-- ============ COMPONENT: stat-card (components/stat-card.blade.php) ============
       Props: icon, label, value
       Pakai: <x-stat-card icon="bi-bag" label="Total produk" :value="$total" /> -->
  <section class="row g-4 mb-5">
    <div class="col-6 col-xl-3">
      <div class="card-x">
        <div class="stat-icon"><i class="bi bi-bag"></i></div>
        <div class="stat-value">23</div>
        <div class="stat-label">Total produk</div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="card-x">
        <div class="stat-icon"><i class="bi bi-eye"></i></div>
        <div class="stat-value">17</div>
        <div class="stat-label">Aktif</div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="card-x">
        <div class="stat-icon"><i class="bi bi-eye-slash"></i></div>
        <div class="stat-value">6</div>
        <div class="stat-label">Nonaktif</div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="card-x">
        <div class="stat-icon"><i class="bi bi-tags"></i></div>
        <div class="stat-value">5</div>
        <div class="stat-label">Kategori</div>
      </div>
    </div>
  </section>

  <!-- ============ COMPONENT: data-table (components/data-table.blade.php) ============ -->
  <section class="card-x">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <!-- Pencarian: form GET biasa. Blade: value="{{ request('q') }}" -->
      <form method="GET" action="#" class="search w-100">
        <input type="search" name="q" class="form-control" placeholder="Cari produk lalu tekan Enter">
      </form>
      <button type="button" class="btn btn-primary px-4" data-open-form data-title="Tambah produk" data-action="/admin/products">
        <i class="bi bi-plus-lg me-2"></i>Tambah produk
      </button>
    </div>

    <div class="table-responsive">
      <table class="table table-x">
        <thead>
          <tr><th style="width:72px">Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody>
          <!-- Blade: @foreach ($products as $product) ... @endforeach  (1 <tr> = 1 produk)
               data-images = daftar url foto dipisah koma -->

          <tr>
            <td><img class="thumb" src="https://picsum.photos/seed/bench-1/200/200" alt=""></td>
            <td class="fw-semibold">Teak Garden Bench<small class="text-muted fw-normal d-block mt-1"><i class="bi bi-images me-1"></i>3 foto</small></td>
            <td class="text-muted">Outdoor Furniture</td>
            <td>Rp 2.200.000</td>
            <td><span class="badge-x badge-on">Aktif</span></td>
            <td class="text-end">
              <button type="button" class="btn btn-soft btn-icon me-1" title="Edit"
                data-open-form data-title="Edit produk" data-action="/admin/products/1" data-method="PUT"
                data-name="Teak Garden Bench" data-category="Outdoor Furniture" data-price="2200000"
                data-description="Bangku taman dari kayu jati." data-active="1"
                data-images="https://picsum.photos/seed/bench-1/200/200,https://picsum.photos/seed/bench-2/200/200,https://picsum.photos/seed/bench-3/200/200">
                <i class="bi bi-pencil"></i>
              </button>
              <form method="POST" action="/admin/products/1" class="d-inline form-delete" data-name="Teak Garden Bench">
                <!-- @csrf @method('DELETE') -->
                <button type="submit" class="btn btn-soft btn-icon text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>

          <tr>
            <td><img class="thumb" src="https://picsum.photos/seed/clock-1/200/200" alt=""></td>
            <td class="fw-semibold">Wooden Wall Clock<small class="text-muted fw-normal d-block mt-1"><i class="bi bi-images me-1"></i>4 foto</small></td>
            <td class="text-muted">Home Decor</td>
            <td>Rp 450.000</td>
            <td><span class="badge-x badge-on">Aktif</span></td>
            <td class="text-end">
              <button type="button" class="btn btn-soft btn-icon me-1" title="Edit"
                data-open-form data-title="Edit produk" data-action="/admin/products/2" data-method="PUT"
                data-name="Wooden Wall Clock" data-category="Home Decor" data-price="450000"
                data-description="Jam dinding kayu handmade." data-active="1"
                data-images="https://picsum.photos/seed/clock-1/200/200,https://picsum.photos/seed/clock-2/200/200,https://picsum.photos/seed/clock-3/200/200,https://picsum.photos/seed/clock-4/200/200">
                <i class="bi bi-pencil"></i>
              </button>
              <form method="POST" action="/admin/products/2" class="d-inline form-delete" data-name="Wooden Wall Clock">
                <button type="submit" class="btn btn-soft btn-icon text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>

          <tr>
            <td><img class="thumb" src="https://picsum.photos/seed/board-1/200/200" alt=""></td>
            <td class="fw-semibold">Teak Cutting Board<small class="text-muted fw-normal d-block mt-1"><i class="bi bi-images me-1"></i>3 foto</small></td>
            <td class="text-muted">Kitchenware</td>
            <td>Rp 250.000</td>
            <td><span class="badge-x badge-off">Nonaktif</span></td>
            <td class="text-end">
              <button type="button" class="btn btn-soft btn-icon me-1" title="Edit"
                data-open-form data-title="Edit produk" data-action="/admin/products/3" data-method="PUT"
                data-name="Teak Cutting Board" data-category="Kitchenware" data-price="250000"
                data-description="Talenan jati tebal." data-active="0"
                data-images="https://picsum.photos/seed/board-1/200/200,https://picsum.photos/seed/board-2/200/200,https://picsum.photos/seed/board-3/200/200">
                <i class="bi bi-pencil"></i>
              </button>
              <form method="POST" action="/admin/products/3" class="d-inline form-delete" data-name="Teak Cutting Board">
                <button type="submit" class="btn btn-soft btn-icon text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>

          <tr>
            <td><img class="thumb" src="https://picsum.photos/seed/bed-1/200/200" alt=""></td>
            <td class="fw-semibold">Solid Wood Bed Frame<small class="text-muted fw-normal d-block mt-1"><i class="bi bi-images me-1"></i>5 foto</small></td>
            <td class="text-muted">Indoor Furniture</td>
            <td>Rp 6.500.000</td>
            <td><span class="badge-x badge-on">Aktif</span></td>
            <td class="text-end">
              <button type="button" class="btn btn-soft btn-icon me-1" title="Edit"
                data-open-form data-title="Edit produk" data-action="/admin/products/4" data-method="PUT"
                data-name="Solid Wood Bed Frame" data-category="Indoor Furniture" data-price="6500000"
                data-description="Rangka tempat tidur kayu solid." data-active="1"
                data-images="https://picsum.photos/seed/bed-1/200/200,https://picsum.photos/seed/bed-2/200/200,https://picsum.photos/seed/bed-3/200/200,https://picsum.photos/seed/bed-4/200/200,https://picsum.photos/seed/bed-5/200/200">
                <i class="bi bi-pencil"></i>
              </button>
              <form method="POST" action="/admin/products/4" class="d-inline form-delete" data-name="Solid Wood Bed Frame">
                <button type="submit" class="btn btn-soft btn-icon text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>

          <tr>
            <td><img class="thumb" src="https://picsum.photos/seed/box-1/200/200" alt=""></td>
            <td class="fw-semibold">Wooden Jewelry Box<small class="text-muted fw-normal d-block mt-1"><i class="bi bi-images me-1"></i>3 foto</small></td>
            <td class="text-muted">Wooden Crafts</td>
            <td>Rp 420.000</td>
            <td><span class="badge-x badge-on">Aktif</span></td>
            <td class="text-end">
              <button type="button" class="btn btn-soft btn-icon me-1" title="Edit"
                data-open-form data-title="Edit produk" data-action="/admin/products/5" data-method="PUT"
                data-name="Wooden Jewelry Box" data-category="Wooden Crafts" data-price="420000"
                data-description="Kotak perhiasan ukir." data-active="1"
                data-images="https://picsum.photos/seed/box-1/200/200,https://picsum.photos/seed/box-2/200/200,https://picsum.photos/seed/box-3/200/200">
                <i class="bi bi-pencil"></i>
              </button>
              <form method="POST" action="/admin/products/5" class="d-inline form-delete" data-name="Wooden Jewelry Box">
                <button type="submit" class="btn btn-soft btn-icon text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>

          <!-- Kondisi kosong (Blade: @empty) -->
          <!--
          <tr><td colspan="6" class="text-center text-muted py-5"><i class="bi bi-inbox fs-1 d-block mb-2"></i>Produk tidak ditemukan.</td></tr>
          -->
        </tbody>
      </table>
    </div>

    <!-- Pagination (Blade: {{ $products->links('pagination::bootstrap-5') }}) -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
      <small class="text-muted">Menampilkan 1–5 dari 23 produk</small>
      <nav aria-label="Halaman">
        <ul class="pagination">
          <li class="page-item disabled"><a class="page-link" href="#"><i class="bi bi-chevron-left"></i></a></li>
          <li class="page-item active"><a class="page-link" href="#">1</a></li>
          <li class="page-item"><a class="page-link" href="#">2</a></li>
          <li class="page-item"><a class="page-link" href="#">3</a></li>
          <li class="page-item"><a class="page-link" href="#">4</a></li>
          <li class="page-item"><a class="page-link" href="#"><i class="bi bi-chevron-right"></i></a></li>
        </ul>
      </nav>
    </div>
  </section>
</div>

<!-- ============ COMPONENT: modal-form (components/modal-form.blade.php) ============
     Satu modal untuk tambah dan edit. Action, judul, dan isi field diisi oleh JS dari atribut data-* tombol. -->
<div class="modal fade" id="formModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" id="productForm" method="POST" action="#" enctype="multipart/form-data" novalidate>
      <!-- @csrf -->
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
          <label class="form-label d-flex justify-content-between">Foto <small class="text-muted fw-normal" id="photoCount"></small></label>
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
          <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" checked>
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

<!-- ============ VENDOR JS ============ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>

<!-- ============ JS: ui.js (public/js/admin/ui.js) — dipakai semua halaman ============ -->
<script>
const UI = {
  toast(icon, title) {
    Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 2200, timerProgressBar: true })
      .fire({ icon, title });
  },
  confirmDelete(name) {
    return Swal.fire({
      title: 'Hapus produk?',
      html: `<b>${name}</b> akan dihapus permanen.`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Hapus',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#d64545',
      cancelButtonColor: '#142C47',
      reverseButtons: true,
    }).then((r) => r.isConfirmed);
  },
};

// Pesan sukses dari server (data-flash di <body>)
if (document.body.dataset.flash) UI.toast('success', document.body.dataset.flash);

// Semua form dengan class .form-delete: konfirmasi dulu, baru submit
document.querySelectorAll('.form-delete').forEach((f) =>
  f.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (await UI.confirmDelete(f.dataset.name)) f.submit();
  })
);
</script>

<!-- ============ JS: product-form.js (public/js/admin/product-form.js) — modal tambah/edit + upload multi foto ============ -->
<script>
const $ = (s) => document.querySelector(s);
const modal = new bootstrap.Modal('#formModal');
const form = $('#productForm');
const fileInput = $('#photoInput');
const dz = $('#dropzone');

// photos: [{ url, file? }]. Foto lama (dari server) hanya punya url, foto baru punya file + url preview.
let photos = [];

function renderPhotos() {
  // Sinkronkan input file asli supaya form submit biasa ikut membawa foto baru
  const dt = new DataTransfer();
  photos.filter((p) => p.file).forEach((p) => dt.items.add(p.file));
  fileInput.files = dt.files;

  // Foto lama yang dipertahankan dikirim sebagai keep[]
  $('#keepFields').innerHTML = photos.filter((p) => !p.file)
    .map((p) => `<input type="hidden" name="keep[]" value="${p.url}">`).join('');

  $('#photoGrid').innerHTML = photos.map((p, i) => `
    <div class="photo">
      <img src="${p.url}" alt="">
      ${i === 0 ? '<span class="photo-cover">Utama</span>' : ''}
      <button type="button" class="photo-remove" data-i="${i}" aria-label="Hapus foto"><i class="bi bi-x-lg"></i></button>
    </div>`).join('');
  $('#photoCount').textContent = photos.length ? `${photos.length} foto` : '';
}

function addFiles(files) {
  [...files].filter((f) => f.type.startsWith('image/'))
    .forEach((file) => photos.push({ file, url: URL.createObjectURL(file) }));
  renderPhotos();
}

dz.onclick = () => fileInput.click();
dz.onkeydown = (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); fileInput.click(); } };
fileInput.onchange = (e) => { addFiles(e.target.files); };
dz.ondragover = (e) => { e.preventDefault(); dz.classList.add('drag'); };
dz.ondragleave = () => dz.classList.remove('drag');
dz.ondrop = (e) => { e.preventDefault(); dz.classList.remove('drag'); addFiles(e.dataTransfer.files); };
$('#photoGrid').onclick = (e) => {
  const btn = e.target.closest('[data-i]');
  if (!btn) return;
  const [removed] = photos.splice(btn.dataset.i, 1);
  if (removed.file) URL.revokeObjectURL(removed.url);
  renderPhotos();
};

// Tombol mana pun dengan atribut data-open-form membuka modal.
// Atribut: data-title, data-action, data-method (PUT untuk edit), data-name, data-category,
// data-price, data-description, data-active, data-images (url dipisah koma)
document.querySelectorAll('[data-open-form]').forEach((btn) =>
  btn.addEventListener('click', () => {
    const d = btn.dataset;
    form.reset();
    form.classList.remove('was-validated');

    $('#modalTitle').textContent = d.title;
    form.action = d.action;
    $('#methodField').disabled = !d.method;          // aktif hanya saat edit
    $('#methodField').value = d.method || 'PUT';

    form.elements.name.value = d.name ?? '';
    if (d.category) form.elements.category.value = d.category;
    form.elements.price.value = d.price ?? '';
    form.elements.description.value = d.description ?? '';
    $('#isActive').checked = d.active !== '0';

    photos = d.images ? d.images.split(',').map((url) => ({ url })) : [];
    renderPhotos();
    modal.show();
  })
);

form.addEventListener('submit', (e) => {
  if (!form.checkValidity()) {
    e.preventDefault();
    form.classList.add('was-validated');
  }
});
</script>
</body>
</html>

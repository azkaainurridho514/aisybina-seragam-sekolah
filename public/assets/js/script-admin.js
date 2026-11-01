
const UI = {
  toast(icon, title) {
    Swal.mixin({
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 2200,
      timerProgressBar: true
    })
      .fire({
        icon,
        title
      });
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

if (document.body.dataset.flash) UI.toast('success', document.body.dataset.flash);

document.querySelectorAll('.form-delete').forEach((f) =>
  f.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (await UI.confirmDelete(f.dataset.name)) f.submit();
  })
);
const $ = (s) => document.querySelector(s);
const modal = new bootstrap.Modal('#formModal');
const form = $('#productForm');
const fileInput = $('#photoInput');
const dz = $('#dropzone');

// photos: [{url, file ? }]. Foto lama (dari server) hanya punya url, foto baru punya file + url preview.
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
    .forEach((file) => photos.push({
      file,
      url: URL.createObjectURL(file)
    }));
  renderPhotos();
}

dz.onclick = () => fileInput.click();
dz.onkeydown = (e) => {
  if (e.key === 'Enter' || e.key === ' ') {
    e.preventDefault();
    fileInput.click();
  }
};
fileInput.onchange = (e) => {
  addFiles(e.target.files);
};
dz.ondragover = (e) => {
  e.preventDefault();
  dz.classList.add('drag');
};
dz.ondragleave = () => dz.classList.remove('drag');
dz.ondrop = (e) => {
  e.preventDefault();
  dz.classList.remove('drag');
  addFiles(e.dataTransfer.files);
};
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
    $('#methodField').disabled = !d.method; // aktif hanya saat edit
    $('#methodField').value = d.method || 'PUT';

    form.elements.name.value = d.name ?? '';
    if (d.category) form.elements.category.value = d.category;
    form.elements.price.value = d.price ?? '';
    form.elements.description.value = d.description ?? '';
    $('#isActive').checked = d.active !== '0';

    photos = d.images ? d.images.split(',').map((url) => ({
      url
    })) : [];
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




// /* ============ JS: ui.js (public/js/admin/ui.js) — helper yang dipakai semua halaman ============ */
// const UI = {
//   rupiah: (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(n) || 0),

//   toast(icon, title) {
//     Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 2200, timerProgressBar: true })
//       .fire({ icon, title });
//   },

//   confirmDelete(name) {
//     return Swal.fire({
//       title: 'Hapus produk?',
//       html: `<b>${name}</b> akan dihapus permanen.`,
//       icon: 'warning',
//       showCancelButton: true,
//       confirmButtonText: 'Hapus',
//       cancelButtonText: 'Batal',
//       confirmButtonColor: '#d64545',
//       cancelButtonColor: '#142C47',
//       reverseButtons: true,
//     }).then((r) => r.isConfirmed);
//   },

//   /* Pagination reusable: UI.paginate(ulElement, halamanAktif, totalHalaman, (p) => ...) */
//   paginate(ul, page, total, onChange) {
//     const item = (label, p, { active = false, disabled = false } = {}) =>
//       `<li class="page-item ${active ? 'active' : ''} ${disabled ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${p}">${label}</a></li>`;
//     let html = item('<i class="bi bi-chevron-left"></i>', page - 1, { disabled: page <= 1 });
//     for (let i = 1; i <= total; i++) html += item(i, i, { active: i === page });
//     html += item('<i class="bi bi-chevron-right"></i>', page + 1, { disabled: page >= total });
//     ul.innerHTML = html;
//     ul.onclick = (e) => {
//       const a = e.target.closest('[data-page]');
//       if (!a) return;
//       e.preventDefault();
//       const p = Number(a.dataset.page);
//       if (p >= 1 && p <= total && p !== page) onChange(p);
//     };
//   },
// };

// /* ============ JS: products.js (public/js/admin/products.js) — khusus halaman produk ============ */
// // TODO: ganti data dummy ini dengan fetch('/admin/products?page=..&q=..') dari Laravel
// let products = Array.from({ length: 23 }, (_, i) => ({
//   id: i + 1,
//   name: ['Teak Garden Bench', 'Wooden Wall Clock', 'Teak Cutting Board', 'Solid Wood Bed Frame', 'Wooden Jewelry Box'][i % 5] + ` ${i + 1}`,
//   category: ['Outdoor Furniture', 'Home Decor', 'Kitchenware', 'Indoor Furniture', 'Wooden Crafts'][i % 5],
//   price: (20 + i * 13) * 10000,
//   description: '',
//   is_active: i % 4 !== 0,
//   images: Array.from({ length: 3 + (i % 3) }, (_, k) => `https://picsum.photos/seed/p${i}-${k}/200/200`),
// }));
// const categories = ['Outdoor Furniture', 'Indoor Furniture', 'Home Decor', 'Kitchenware', 'Wooden Crafts'];

// const state = { page: 1, perPage: 6, q: '' };
// const $ = (s) => document.querySelector(s);
// const modal = new bootstrap.Modal('#formModal');
// const form = $('#productForm');

// $('select[name=category]').innerHTML = categories.map((c) => `<option>${c}</option>`).join('');

// function renderStats() {
//   const stats = [
//     ['bi-bag', 'Total produk', products.length],
//     ['bi-eye', 'Aktif', products.filter((p) => p.is_active).length],
//     ['bi-eye-slash', 'Nonaktif', products.filter((p) => !p.is_active).length],
//     ['bi-tags', 'Kategori', categories.length],
//   ];
//   $('#stats').innerHTML = stats.map(([icon, label, val]) => `
//     <div class="col-6 col-xl-3">
//       <div class="card-x">
//         <div class="stat-icon"><i class="bi ${icon}"></i></div>
//         <div class="stat-value">${val}</div>
//         <div class="stat-label">${label}</div>
//       </div>
//     </div>`).join('');
// }

// function renderTable() {
//   const q = state.q.toLowerCase();
//   const filtered = products.filter((p) => p.name.toLowerCase().includes(q) || p.category.toLowerCase().includes(q));
//   const totalPages = Math.max(1, Math.ceil(filtered.length / state.perPage));
//   state.page = Math.min(state.page, totalPages);
//   const start = (state.page - 1) * state.perPage;
//   const rows = filtered.slice(start, start + state.perPage);

//   $('#tableBody').innerHTML = rows.length
//     ? rows.map((p) => `
//       <tr>
//         <td>${p.images[0] ? `<img class="thumb" src="${p.images[0]}" alt="">` : '<div class="thumb d-grid text-muted" style="place-items:center"><i class="bi bi-image"></i></div>'}</td>
//         <td class="fw-semibold">${p.name}<small class="text-muted fw-normal d-block mt-1"><i class="bi bi-images me-1"></i>${p.images.length} foto</small></td>
//         <td class="text-muted">${p.category}</td>
//         <td>${UI.rupiah(p.price)}</td>
//         <td><span class="badge-x ${p.is_active ? 'badge-on' : 'badge-off'}">${p.is_active ? 'Aktif' : 'Nonaktif'}</span></td>
//         <td class="text-end">
//           <button class="btn btn-soft btn-icon me-1" data-action="edit" data-id="${p.id}" title="Edit"><i class="bi bi-pencil"></i></button>
//           <button class="btn btn-soft btn-icon text-danger" data-action="delete" data-id="${p.id}" title="Hapus"><i class="bi bi-trash"></i></button>
//         </td>
//       </tr>`).join('')
//     : `<tr><td colspan="6"><div class="empty"><i class="bi bi-inbox fs-1 d-block mb-2"></i>Produk tidak ditemukan.</div></td></tr>`;

//   $('#pageInfo').textContent = filtered.length
//     ? `Menampilkan ${start + 1}–${start + rows.length} dari ${filtered.length} produk`
//     : '';
//   UI.paginate($('#pagination'), state.page, totalPages, (p) => { state.page = p; renderTable(); });
// }

// /* ---- upload multi foto ---- */
// // photos: [{ url, file? }]. Foto lama (dari server) hanya punya url, foto baru punya file + url preview.
// let photos = [];
// const dz = $('#dropzone'), fileInput = $('#photoInput');

// function renderPhotos() {
//   $('#photoGrid').innerHTML = photos.map((p, i) => `
//     <div class="photo">
//       <img src="${p.url}" alt="">
//       ${i === 0 ? '<span class="photo-cover">Utama</span>' : ''}
//       <button type="button" class="photo-remove" data-i="${i}" aria-label="Hapus foto"><i class="bi bi-x-lg"></i></button>
//     </div>`).join('');
//   $('#photoCount').textContent = photos.length ? `${photos.length} foto` : '';
// }

// function addFiles(files) {
//   [...files].filter((f) => f.type.startsWith('image/'))
//     .forEach((file) => photos.push({ file, url: URL.createObjectURL(file) }));
//   renderPhotos();
// }

// dz.onclick = () => fileInput.click();
// dz.onkeydown = (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); fileInput.click(); } };
// fileInput.onchange = (e) => { addFiles(e.target.files); fileInput.value = ''; };
// dz.ondragover = (e) => { e.preventDefault(); dz.classList.add('drag'); };
// dz.ondragleave = () => dz.classList.remove('drag');
// dz.ondrop = (e) => { e.preventDefault(); dz.classList.remove('drag'); addFiles(e.dataTransfer.files); };
// $('#photoGrid').onclick = (e) => {
//   const btn = e.target.closest('[data-i]');
//   if (!btn) return;
//   const [removed] = photos.splice(btn.dataset.i, 1);
//   if (removed.file) URL.revokeObjectURL(removed.url);
//   renderPhotos();
// };

// function openForm(product = null) {
//   form.reset();
//   form.classList.remove('was-validated');
//   $('#modalTitle').textContent = product ? 'Edit produk' : 'Tambah produk';
//   photos = product ? product.images.map((url) => ({ url })) : [];
//   renderPhotos();
//   form.id.value = product?.id ?? '';
//   if (product) {
//     form.name.value = product.name;
//     form.category.value = product.category;
//     form.price.value = product.price;
//     form.description.value = product.description;
//     form.is_active.checked = product.is_active;
//   }
//   modal.show();
// }

// $('#btnAdd').onclick = () => openForm();
// $('#search').oninput = (e) => { state.q = e.target.value; state.page = 1; renderTable(); };

// $('#tableBody').onclick = async (e) => {
//   const btn = e.target.closest('[data-action]');
//   if (!btn) return;
//   const product = products.find((p) => p.id == btn.dataset.id);

//   if (btn.dataset.action === 'edit') return openForm(product);

//   if (await UI.confirmDelete(product.name)) {
//     // TODO: fetch(`/admin/products/${product.id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': ... } })
//     products = products.filter((p) => p.id != product.id);
//     renderStats(); renderTable();
//     UI.toast('success', 'Produk dihapus');
//   }
// };

// form.onsubmit = (e) => {
//   e.preventDefault();
//   if (!form.checkValidity()) return form.classList.add('was-validated');

//   const data = {
//     name: form.name.value.trim(),
//     category: form.category.value,
//     price: Number(form.price.value),
//     description: form.description.value,
//     is_active: form.is_active.checked,
//     images: photos.map((p) => p.url),
//   };

//   // TODO: kirim ke Laravel pakai FormData. Foto baru: photos.filter(p => p.file).forEach(p => fd.append('images[]', p.file)).
//   // Foto lama yang masih dipertahankan: kirim url/path-nya (mis. fd.append('keep[]', p.url)) supaya server tahu mana yang dihapus.
//   if (form.id.value) {
//     Object.assign(products.find((p) => p.id == form.id.value), data);
//     UI.toast('success', 'Produk diperbarui');
//   } else {
//     products.unshift({ id: Date.now(), ...data });
//     UI.toast('success', 'Produk ditambahkan');
//   }
//   modal.hide();
//   renderStats(); renderTable();
// };

// renderStats();
// renderTable();
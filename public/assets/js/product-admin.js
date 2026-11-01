(() => {
    const $ = (s, root = document) => root.querySelector(s);

    const page = $('#productPage');
    const BASE = page.dataset.url;
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;
    const MAX_PHOTOS = 10;
    const FIELD_NAMES = ['name', 'category_id', 'price', 'description'];

    const esc = (s) =>
        String(s ?? '').replace(/[&<>"']/g, (c) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
        }[c]));

    const UI = {
        toast(icon, title) {
            Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2200,
                timerProgressBar: true,
            }).fire({ icon, title });
        },
        confirmDelete(name) {
            return Swal.fire({
                title: 'Hapus produk?',
                html: `<b>${esc(name)}</b> akan dihapus permanen.`,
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

    async function api(url, { method = 'GET', body = null } = {}) {
        let res;
        try {
            res = await fetch(url, {
                method,
                body,
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
        } catch {
            const err = new Error('Tidak ada koneksi. Periksa internet Anda lalu coba lagi.');
            err.status = 0;
            throw err;
        }

        let data = null;
        try { data = await res.json(); } catch { }

        if (!res.ok) {
            const messages = {
                401: 'Sesi login berakhir. Silakan masuk kembali.',
                403: 'Anda tidak memiliki akses.',
                404: 'Data tidak ditemukan.',
                413: 'Ukuran file terlalu besar.',
                419: 'Sesi halaman kedaluwarsa. Muat ulang halaman lalu coba lagi.',
                429: 'Terlalu banyak permintaan. Coba lagi sebentar lagi.',
            };
            const err = new Error(data?.message || messages[res.status] || 'Terjadi kesalahan. Silakan coba lagi.');
            err.status = res.status;
            err.errors = data?.errors || null;
            throw err;
        }
        return data;
    }

    const rows = $('#productRows');
    const pager = $('#pagination');
    const info = $('#pageInfo');
    const searchForm = $('#searchForm');
    const searchInput = $('#searchInput');

    const state = { q: '', page: 1 };
    const cache = new Map();

    async function load(pageNo = state.page) {
        const params = new URLSearchParams({ page: pageNo });
        if (state.q) params.set('q', state.q);

        rows.style.opacity = '.5';
        try {
            const res = await api(`${BASE}?${params}`);

            if (!res.data.length && res.meta.current_page > 1) {
                return load(res.meta.last_page);
            }

            state.page = res.meta.current_page;
            cache.clear();
            res.data.forEach((p) => cache.set(p.id, p));
            renderRows(res.data);
            renderPager(res.meta);
        } catch (err) {
            UI.toast('error', err.message);
        } finally {
            rows.style.opacity = '';
        }
    }

    function renderRows(items) {
        if (!items.length) {
            rows.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-5">${state.q ? 'Produk tidak ditemukan.' : 'Belum ada produk.'
                }</td></tr>`;
            return;
        }

        rows.innerHTML = items.map((p) => `
      <tr>
        <td>${p.images[0]
                ? `<img class="thumb" src="${esc(p.images[0].url)}" alt="">`
                : '<div class="thumb"></div>'}</td>
        <td class="fw-semibold">${esc(p.name)}
          <small class="text-muted fw-normal d-block mt-1"><i class="bi bi-images me-1"></i>${p.images.length} foto</small>
        </td>
        <td class="text-muted">${esc(p.category?.name ?? '-')}</td>
        <td>${esc(p.price_formatted)}</td>
        <td><span class="badge-x ${p.is_active ? 'badge-on' : 'badge-off'}">${p.is_active ? 'Aktif' : 'Nonaktif'}</span></td>
        <td class="text-end">
          <button type="button" class="btn btn-soft btn-icon me-1" title="Edit" data-edit="${esc(p.id)}"><i class="bi bi-pencil"></i></button>
          <button type="button" class="btn btn-soft btn-icon text-danger" title="Hapus" data-delete="${esc(p.id)}"><i class="bi bi-trash"></i></button>
        </td>
      </tr>`).join('');
    }

    function renderPager(m) {
        info.textContent = m.total
            ? `Menampilkan ${m.from}–${m.to} dari ${m.total} produk`
            : 'Tidak ada produk';

        if (m.last_page <= 1) {
            pager.innerHTML = '';
            return;
        }

        const start = Math.max(1, Math.min(m.current_page - 2, m.last_page - 4));
        const end = Math.min(m.last_page, start + 4);
        const item = (label, p, { active = false, disabled = false } = {}) =>
            `<li class="page-item ${active ? 'active' : ''} ${disabled ? 'disabled' : ''}">
         <a class="page-link" href="#" data-page="${p}">${label}</a></li>`;

        let html = item('<i class="bi bi-chevron-left"></i>', m.current_page - 1, { disabled: m.current_page === 1 });
        for (let i = start; i <= end; i++) html += item(i, i, { active: i === m.current_page });
        html += item('<i class="bi bi-chevron-right"></i>', m.current_page + 1, { disabled: m.current_page === m.last_page });
        pager.innerHTML = html;
    }

    pager.addEventListener('click', (e) => {
        const a = e.target.closest('[data-page]');
        if (!a) return;
        e.preventDefault();
        const li = a.closest('.page-item');
        if (li.classList.contains('disabled') || li.classList.contains('active')) return;
        load(Number(a.dataset.page));
    });

    searchForm.addEventListener('submit', (e) => {
        e.preventDefault();
        state.q = searchInput.value.trim();
        load(1);
    });

    searchInput.addEventListener('input', () => {
        if (!searchInput.value && state.q) {
            state.q = '';
            load(1);
        }
    });

    rows.addEventListener('click', async (e) => {
        const editBtn = e.target.closest('[data-edit]');
        const delBtn = e.target.closest('[data-delete]');

        if (editBtn) return openForm(cache.get(editBtn.dataset.edit));

        if (delBtn) {
            const p = cache.get(delBtn.dataset.delete);
            if (!p || !(await UI.confirmDelete(p.name))) return;
            try {
                const res = await api(`${BASE}/${p.slug}`, { method: 'DELETE' });
                UI.toast('success', res.message);
                load(state.page);
            } catch (err) {
                UI.toast('error', err.message);
            }
        }
    });

    const modalEl = $('#formModal');
    const modal = new bootstrap.Modal(modalEl);
    const form = $('#productForm');
    const saveBtn = form.querySelector('[type="submit"]');
    const fileInput = $('#photoInput');
    const dz = $('#dropzone');

    let editingId = null;
    let photos = [];

    function renderPhotos() {
        const dt = new DataTransfer();
        photos.filter((p) => p.file).forEach((p) => dt.items.add(p.file));
        fileInput.files = dt.files;

        $('#keepFields').innerHTML = photos
            .filter((p) => !p.file)
            .map((p) => `<input type="hidden" name="keep[]" value="${esc(p.id)}">`)
            .join('');

        $('#photoGrid').innerHTML = photos.map((p, i) => `
      <div class="photo">
        <img src="${esc(p.url)}" alt="">
        ${i === 0 ? '<span class="photo-cover">Utama</span>' : ''}
        <button type="button" class="photo-remove" data-i="${i}" aria-label="Hapus foto"><i class="bi bi-x-lg"></i></button>
      </div>`).join('');

        $('#photoCount').textContent = photos.length ? `${photos.length} foto` : '';
    }

    function addFiles(files) {
        const images = [...files].filter((f) => f.type.startsWith('image/'));
        const room = Math.max(MAX_PHOTOS - photos.length, 0);

        if (images.length > room) UI.toast('warning', `Maksimal ${MAX_PHOTOS} foto per produk.`);

        images.slice(0, room).forEach((file) =>
            photos.push({ file, url: URL.createObjectURL(file) }));
        renderPhotos();
    }

    dz.onclick = () => fileInput.click();
    dz.onkeydown = (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            fileInput.click();
        }
    };
    fileInput.onchange = (e) => addFiles(e.target.files);
    dz.ondragover = (e) => { e.preventDefault(); dz.classList.add('drag'); };
    dz.ondragleave = () => dz.classList.remove('drag');
    dz.ondrop = (e) => {
        e.preventDefault();
        dz.classList.remove('drag');
        addFiles(e.dataTransfer.files);
    };
    $('#photoGrid').onclick = (e) => {
        const btn = e.target.closest('[data-i]');
        if (!btn) return;
        const [removed] = photos.splice(Number(btn.dataset.i), 1);
        if (removed.file) URL.revokeObjectURL(removed.url);
        renderPhotos();
    };

    modalEl.addEventListener('hidden.bs.modal', () => {
        photos.forEach((p) => p.file && URL.revokeObjectURL(p.url));
        photos = [];
        renderPhotos();
    });

    function clearErrors() {
        form.classList.remove('was-validated');
        form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
        form.querySelectorAll('.invalid-feedback[data-default]').forEach((fb) => {
            fb.textContent = fb.dataset.default;
        });
    }

    function showErrors(errors) {
        const general = [];

        Object.entries(errors).forEach(([key, msgs]) => {
            const name = key.split('.')[0];
            const field = FIELD_NAMES.includes(name) ? form.elements[name] : null;

            if (field) {
                field.classList.add('is-invalid');
                const fb = field.nextElementSibling;
                if (fb?.classList.contains('invalid-feedback')) {
                    fb.dataset.default ??= fb.textContent;
                    fb.textContent = msgs[0];
                }
            } else {
                general.push(msgs[0]);
            }
        });

        if (general.length) UI.toast('error', general[0]);
    }

    function openForm(p = null) {
        form.reset();
        clearErrors();
        editingId = p?.slug ?? null;

        $('#modalTitle').textContent = p ? 'Edit produk' : 'Tambah produk';
        $('#methodField').disabled = !p;

        form.elements.name.value = p?.name ?? '';
        form.elements.category_id.value = p?.category?.id ?? '';
        form.elements.price.value = p?.price ?? '';
        form.elements.description.value = p?.description ?? '';
        $('#isActive').checked = p ? p.is_active : true;

        photos = p ? p.images.map((img) => ({ id: img.id, url: img.url })) : [];
        renderPhotos();
        modal.show();
    }

    $('#btnAdd').addEventListener('click', () => openForm());

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearErrors();

        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }

        const url = editingId ? `${BASE}/${editingId}` : BASE;
        saveBtn.disabled = true;
        saveBtn.textContent = 'Menyimpan…';

        try {
            const res = await api(url, { method: 'POST', body: new FormData(form) });
            modal.hide();
            UI.toast('success', res.message);
            load(editingId ? state.page : 1);
        } catch (err) {
            if (err.status === 422 && err.errors) {
                showErrors(err.errors);
            } else {
                UI.toast('error', err.message);
            }
        } finally {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Simpan';
        }
    });

    load(1);
})();
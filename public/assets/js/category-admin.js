(() => {
    const $ = (s, root = document) => root.querySelector(s);

    const page = $('#categoryPage');
    const BASE = page.dataset.url;
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;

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
                title: 'Hapus kategori?',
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

    const rows = $('#categoryRows');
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
            res.data.forEach((c) => cache.set(c.id, c));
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
            rows.innerHTML = `<tr><td colspan="3" class="text-center text-muted py-5">${state.q ? 'Kategori tidak ditemukan.' : 'Belum ada kategori.'
                }</td></tr>`;
            return;
        }

        rows.innerHTML = items.map((c) => `
      <tr>
        <td class="fw-semibold">${esc(c.name)}</td>
        <td class="text-muted">${c.products_count} produk</td>
        <td class="text-end">
          <button type="button" class="btn btn-soft btn-icon me-1" title="Edit" data-edit="${esc(c.id)}"><i class="bi bi-pencil"></i></button>
          <button type="button" class="btn btn-soft btn-icon text-danger" title="Hapus" data-delete="${esc(c.id)}"><i class="bi bi-trash"></i></button>
        </td>
      </tr>`).join('');
    }

    function renderPager(m) {
        info.textContent = m.total
            ? `Menampilkan ${m.from}–${m.to} dari ${m.total} kategori`
            : 'Tidak ada kategori';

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
            const c = cache.get(delBtn.dataset.delete);
            if (!c || !(await UI.confirmDelete(c.name))) return;
            try {
                const res = await api(`${BASE}/${c.id}`, { method: 'DELETE' });
                UI.toast('success', res.message);
                load(state.page);
            } catch (err) {
                if (err.status === 409) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Tidak bisa dihapus',
                        text: err.message,
                        confirmButtonText: 'Tutup',
                        confirmButtonColor: '#142C47',
                    });
                } else {
                    UI.toast('error', err.message);
                }
            }
        }
    });

    const modalEl = $('#formModal');
    const modal = new bootstrap.Modal(modalEl);
    const form = $('#categoryForm');
    const nameInput = $('#categoryName');
    const nameFeedback = nameInput.nextElementSibling;
    const defaultFeedback = nameFeedback.textContent;
    const saveBtn = form.querySelector('[type="submit"]');

    let editingId = null;

    function clearErrors() {
        form.classList.remove('was-validated');
        nameInput.classList.remove('is-invalid');
        nameFeedback.textContent = defaultFeedback;
    }

    function openForm(c = null) {
        form.reset();
        clearErrors();
        editingId = c?.id ?? null;

        $('#modalTitle').textContent = c ? 'Edit kategori' : 'Tambah kategori';
        $('#methodField').disabled = !c;
        nameInput.value = c?.name ?? '';
        modal.show();
    }

    modalEl.addEventListener('shown.bs.modal', () => nameInput.focus());
    $('#btnAdd').addEventListener('click', () => openForm());

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearErrors();

        if (!nameInput.value.trim()) {
            nameInput.value = '';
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
            if (err.status === 422 && err.errors?.name) {
                nameInput.classList.add('is-invalid');
                nameFeedback.textContent = err.errors.name[0];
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
/**
 * app.js
 * Logic untuk halaman index.html: load, search, filter, sort,
 * pagination, product card rendering, image carousel & preview modal.
 *
 * Semua akses data produk melalui loadProducts() (lihat data.js)
 * sehingga layer ini siap diganti ke pemanggilan REST API.
 */

const WHATSAPP_NUMBER = "6281234567890"; // ganti dengan nomor WhatsApp asli
const ITEMS_PER_PAGE = 8;

const state = {
  allProducts: [],
  filtered: [],
  currentPage: 1,
  search: "",
  category: "all",
  sort: "default",
};

// Elemen preview modal aktif (produk + index gambar yang sedang dibuka)
const previewState = {
  images: [],
  index: 0,
};

$(document).ready(function () {
  initCategoryFilter();
  bindControlEvents();
  bindPreviewModalEvents();

  loadProducts().then((data) => {
    state.allProducts = data;
    applyFilters();
  });
});

/* ---------------------------------------------------------
   Kategori
--------------------------------------------------------- */
function initCategoryFilter() {
  loadCategories().then((cats) => {
    const $select = $("#categoryFilter");
    cats.forEach((cat) => {
      $select.append(`<option value="${cat.slug}">${cat.label}</option>`);
    });
  });
}

/* ---------------------------------------------------------
   Event bindings
--------------------------------------------------------- */
function bindControlEvents() {
  let searchTimer;
  $("#searchInput").on("input", function () {
    clearTimeout(searchTimer);
    const value = $(this).val();
    searchTimer = setTimeout(() => {
      state.search = value;
      state.currentPage = 1;
      applyFilters();
    }, 200);
  });

  $("#categoryFilter").on("change", function () {
    state.category = $(this).val();
    state.currentPage = 1;
    applyFilters();
  });

  $("#sortSelect").on("change", function () {
    state.sort = $(this).val();
    state.currentPage = 1;
    applyFilters();
  });
}

/* ---------------------------------------------------------
   Filter + Search + Sort pipeline
--------------------------------------------------------- */
function filterProducts(items, keyword, categorySlug) {
  const kw = keyword.trim().toLowerCase();

  return items.filter((product) => {
    const matchCategory =
      categorySlug === "all" || product.category_slug === categorySlug;

    if (!matchCategory) return false;
    if (!kw) return true;

    const haystack = `${product.name} ${product.category} ${product.description}`.toLowerCase();
    return haystack.includes(kw);
  });
}

function sortProducts(items, sortType) {
  const sorted = [...items];

  switch (sortType) {
    case "newest":
      sorted.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
      break;
    case "price-desc":
      sorted.sort((a, b) => b.price - a.price);
      break;
    case "price-asc":
      sorted.sort((a, b) => a.price - b.price);
      break;
    default:
      // default: urutan id/API asli
      sorted.sort((a, b) => a.id - b.id);
  }

  return sorted;
}

function applyFilters() {
  const filtered = filterProducts(state.allProducts, state.search, state.category);
  state.filtered = sortProducts(filtered, state.sort);
  renderProducts();
  renderPagination();
}

/* ---------------------------------------------------------
   Render product grid
--------------------------------------------------------- */
function renderProducts() {
  const $grid = $("#productGrid");
  const $empty = $("#emptyState");
  const $count = $("#resultCount");

  const total = state.filtered.length;
  $count.text(`${total} produk ditemukan`);

  if (total === 0) {
    $grid.empty().addClass("d-none");
    $empty.removeClass("d-none");
    return;
  }

  $grid.removeClass("d-none");
  $empty.addClass("d-none");

  const start = (state.currentPage - 1) * ITEMS_PER_PAGE;
  const pageItems = state.filtered.slice(start, start + ITEMS_PER_PAGE);

  $grid.empty();
  pageItems.forEach((product) => {
    $grid.append(buildProductCard(product));
  });

  if (window.AOS) AOS.refreshHard();
}

/* ---------------------------------------------------------
   Product card markup (shared with related products on detail.js
   via buildProductCard being reused there too)
--------------------------------------------------------- */
function buildProductCard(product) {
  const carouselId = `carousel-product-${product.id}`;
  const hasMultiple = product.images.length > 1;

  const slides = product.images
    .map(
      (img, idx) => `
      <div class="carousel-item ${idx === 0 ? "active" : ""}">
        <img src="${img}" alt="${product.name}" loading="lazy"
             onclick="openImagePreview(${JSON.stringify(product.images).replace(/"/g, "&quot;")}, ${idx})">
      </div>`
    )
    .join("");

  const indicators = hasMultiple
    ? `<div class="carousel-indicators">
        ${product.images
          .map(
            (_, idx) =>
              `<button type="button" data-bs-target="#${carouselId}" data-bs-slide-to="${idx}" class="${idx === 0 ? "active" : ""}" aria-label="Gambar ${idx + 1}"></button>`
          )
          .join("")}
      </div>`
    : "";

  const controls = hasMultiple
    ? `
      <button class="carousel-control-prev" type="button" data-bs-target="#${carouselId}" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#${carouselId}" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
      </button>`
    : "";

  return `
    <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up">
      <div class="product-card">
        <div class="product-image-wrapper">
          <div id="${carouselId}" class="carousel slide" data-bs-touch="true">
            <div class="carousel-inner">${slides}</div>
            ${controls}
            ${indicators}
          </div>
        </div>
        <div class="product-card-body">
          <span class="badge-category">${product.category}</span>
          <h3><a href="detail.html?id=${product.id}" class="text-decoration-none" style="color:inherit;">${product.name}</a></h3>
          <div class="product-price">${formatPrice(product.price)}</div>
          <p class="product-desc">${product.description}</p>
          <a href="detail.html?id=${product.id}" class="btn btn-outline-accent btn-sm">Lihat Detail</a>
        </div>
      </div>
    </div>`;
}

function formatPrice(price) {
  return "Rp " + price.toLocaleString("id-ID");
}

/* ---------------------------------------------------------
   Pagination
--------------------------------------------------------- */
function renderPagination() {
  const $pagination = $("#pagination");
  const totalPages = Math.ceil(state.filtered.length / ITEMS_PER_PAGE);
  $pagination.empty();

  if (totalPages <= 1) return;

  const prevDisabled = state.currentPage === 1 ? "disabled" : "";
  $pagination.append(`
    <li class="page-item ${prevDisabled}">
      <a class="page-link" href="#" data-page="${state.currentPage - 1}" aria-label="Sebelumnya">&laquo;</a>
    </li>`);

  for (let i = 1; i <= totalPages; i++) {
    const active = i === state.currentPage ? "active" : "";
    $pagination.append(`
      <li class="page-item ${active}">
        <a class="page-link" href="#" data-page="${i}">${i}</a>
      </li>`);
  }

  const nextDisabled = state.currentPage === totalPages ? "disabled" : "";
  $pagination.append(`
    <li class="page-item ${nextDisabled}">
      <a class="page-link" href="#" data-page="${state.currentPage + 1}" aria-label="Berikutnya">&raquo;</a>
    </li>`);

  $pagination.find(".page-link").on("click", function (e) {
    e.preventDefault();
    const page = parseInt($(this).data("page"));
    const totalPages = Math.ceil(state.filtered.length / ITEMS_PER_PAGE);
    if (page < 1 || page > totalPages || page === state.currentPage) return;
    state.currentPage = page;
    renderProducts();
    renderPagination();
    $("html, body").animate({ scrollTop: $("#katalog").offset().top - 90 }, 250);
  });
}

/* ---------------------------------------------------------
   Image preview modal (fullscreen)
--------------------------------------------------------- */
function openImagePreview(images, startIndex) {
  previewState.images = Array.isArray(images) ? images : [images];
  previewState.index = startIndex || 0;
  renderPreviewImage();

  const modalEl = document.getElementById("imagePreviewModal");
  const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
  modal.show();
}

function renderPreviewImage() {
  const { images, index } = previewState;
  const $modal = $("#imagePreviewModal");

  $modal.find(".preview-image").attr("src", images[index]).attr("alt", "Preview produk");

  const hasMultiple = images.length > 1;
  $modal.find(".preview-control, .preview-indicators").toggleClass("d-none", !hasMultiple);

  const $indicators = $modal.find(".preview-indicators").empty();
  if (hasMultiple) {
    images.forEach((_, i) => {
      $indicators.append(`<span class="${i === index ? "active" : ""}"></span>`);
    });
  }
}

function bindPreviewModalEvents() {
  $(".preview-control.prev").on("click", () => {
    previewState.index =
      (previewState.index - 1 + previewState.images.length) % previewState.images.length;
    renderPreviewImage();
  });
  $(".preview-control.next").on("click", () => {
    previewState.index = (previewState.index + 1) % previewState.images.length;
    renderPreviewImage();
  });

  $(document).on("keydown", function (e) {
    const modalEl = document.getElementById("imagePreviewModal");
    if (!modalEl.classList.contains("show")) return;
    if (e.key === "ArrowLeft") $(".preview-control.prev").trigger("click");
    if (e.key === "ArrowRight") $(".preview-control.next").trigger("click");
  });
}

/* ---------------------------------------------------------
   Contact via WhatsApp (dipakai juga oleh detail.js)
--------------------------------------------------------- */
function contactWhatsApp(productName) {
  const message = productName
    ? `Halo, saya tertarik dengan produk "${productName}" dari Aisybina.`
    : "Halo, saya ingin bertanya tentang produk Aisybina Seragam Sekolah.";

  const url = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(message)}`;

  Swal.fire({
    title: "Hubungi Kami",
    text: "Anda akan diarahkan ke WhatsApp.",
    icon: "question",
    showCancelButton: true,
    confirmButtonText: "Lanjutkan",
    cancelButtonText: "Batal",
    confirmButtonColor: "#1b3a5c",
  }).then((result) => {
    if (result.isConfirmed) {
      window.open(url, "_blank");
    }
  });
}

const NO_IMAGE = "https://placehold.co/700x525/eef1f4/1b3a5c?text=No+Image";
const state = { search: "", category: "", sort: "latest" };
const previewState = { images: [], index: 0 };

$(function () {
  bindPreviewModalEvents();

  if (!$("#productGrid").length) return; // halaman detail hanya butuh kartu & preview

  bindControlEvents();
  loadProducts(1);
});

/* ---------- Fetch ---------- */
function loadProducts(page) {
  $("#resultCount").text("Memuat produk...");

  $.get("/product-data", {
    page: page,
    search: state.search,
    category_id: state.category,
    sort: state.sort,
  })
    .done(renderProducts)
    .fail(() => Swal.fire("Error", "Gagal memuat produk", "error"));
}

function bindControlEvents() {
  let timer;
  $("#searchInput").on("input", function () {
    clearTimeout(timer);
    const value = $(this).val();
    timer = setTimeout(() => {
      state.search = value;
      loadProducts(1);
    }, 400);
  });

  $("#categoryFilter").on("change", function () {
    state.category = $(this).val();
    loadProducts(1);
  });

  $("#sortSelect").on("change", function () {
    state.sort = $(this).val();
    loadProducts(1);
  });

  $("#pagination").on("click", ".page-link", function (e) {
    e.preventDefault();
    const page = parseInt($(this).data("page"));
    if (!page) return;
    loadProducts(page);
    $("html, body").animate({ scrollTop: $("#katalog").offset().top - 90 }, 250);
  });
}

/* ---------- Render ---------- */
function renderProducts(res) {
  $("#resultCount").text(`${res.total} produk ditemukan`);

  const empty = res.data.length === 0;
  $("#productGrid").toggleClass("d-none", empty).html(res.data.map(buildProductCard).join(""));
  $("#emptyState").toggleClass("d-none", !empty);

  renderPagination(res.current_page, res.last_page);
  if (window.AOS) AOS.refreshHard();
}

function renderPagination(current, last) {
  const $p = $("#pagination").empty();
  if (last <= 1) return;

  const item = (label, page, disabled, active) => `
    <li class="page-item ${disabled ? "disabled" : ""} ${active ? "active" : ""}">
      <a class="page-link" href="#" data-page="${page}">${label}</a>
    </li>`;

  let html = item("&laquo;", current - 1, current === 1);
  for (let i = 1; i <= last; i++) html += item(i, i, false, i === current);
  html += item("&raquo;", current + 1, current === last);

  $p.html(html);
}

/* ---------- Kartu produk (dipakai juga di detail) ---------- */
function buildProductCard(product) {
  const images = product.images.length ? product.images : [NO_IMAGE];
  const carouselId = `carousel-product-${product.id}`;
  const hasMultiple = images.length > 1;
  const imagesAttr = JSON.stringify(images).replace(/"/g, "&quot;");
  const url = `/detail/${product.slug}`;

  const slides = images
    .map(
      (img, idx) => `
      <div class="carousel-item ${idx === 0 ? "active" : ""}">
        <img src="${esc(img)}" alt="${esc(product.name)}" loading="lazy"
             onclick="openImagePreview(${imagesAttr}, ${idx})">
      </div>`
    )
    .join("");

  const indicators = hasMultiple
    ? `<div class="carousel-indicators">
        ${images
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
          <span class="badge-category">${esc(product.category)}</span>
          <h3><a href="${url}" class="text-decoration-none" style="color:inherit;">${esc(product.name)}</a></h3>
          <div class="product-price">${formatPrice(product.price)}</div>
          <p class="product-desc">${esc(product.description)}</p>
          <a href="${url}" class="btn btn-outline-accent btn-sm">Lihat Detail</a>
        </div>
      </div>
    </div>`;
}

/* ---------- Preview gambar fullscreen (tidak berubah) ---------- */
function openImagePreview(images, startIndex) {
  previewState.images = Array.isArray(images) ? images : [images];
  previewState.index = startIndex || 0;
  renderPreviewImage();
  bootstrap.Modal.getOrCreateInstance(document.getElementById("imagePreviewModal")).show();
}

function renderPreviewImage() {
  const { images, index } = previewState;
  const $modal = $("#imagePreviewModal");

  $modal.find(".preview-image").attr("src", images[index]).attr("alt", "Preview produk");

  const hasMultiple = images.length > 1;
  $modal.find(".preview-control, .preview-indicators").toggleClass("d-none", !hasMultiple);

  const $indicators = $modal.find(".preview-indicators").empty();
  if (hasMultiple) {
    images.forEach((_, i) => $indicators.append(`<span class="${i === index ? "active" : ""}"></span>`));
  }
}

function bindPreviewModalEvents() {
  $(".preview-control.prev").on("click", () => {
    previewState.index = (previewState.index - 1 + previewState.images.length) % previewState.images.length;
    renderPreviewImage();
  });
  $(".preview-control.next").on("click", () => {
    previewState.index = (previewState.index + 1) % previewState.images.length;
    renderPreviewImage();
  });

  $(document).on("keydown", function (e) {
    if (!document.getElementById("imagePreviewModal").classList.contains("show")) return;
    if (e.key === "ArrowLeft") $(".preview-control.prev").trigger("click");
    if (e.key === "ArrowRight") $(".preview-control.next").trigger("click");
  });
}
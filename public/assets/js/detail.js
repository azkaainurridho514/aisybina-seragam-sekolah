/**
 * detail.js
 * Logic untuk halaman detail.html: ambil product ID dari query string,
 * render detail produk, gallery, related products, dan SEO dinamis.
 */

const SITE_URL = "https://www.aisybina-export.com"; // ganti saat production

const detailState = {
  product: null,
  activeImageIndex: 0,
};

$(document).ready(function () {
  const id = getProductIdentifier();

  loadProducts().then((products) => {
    const product = products.find((p) => String(p.id) === String(id));

    if (!product) {
      renderNotFound();
      return;
    }

    detailState.product = product;
    renderProductDetail(product);
    updatePageSEO(product);
    renderRelatedProducts(products, product);
  });
});

/**
 * getProductIdentifier()
 * Dipisahkan agar nantinya mudah diganti dari query string (?id=)
 * menjadi URL slug (mis. /produk/seragam-sd-putih-merah).
 */
function getProductIdentifier() {
  const params = new URLSearchParams(window.location.search);
  return params.get("id");
}

/* ---------------------------------------------------------
   Render detail produk
--------------------------------------------------------- */
function renderProductDetail(product) {
  document.title = `${product.name} | Aisybina`;

  $("#breadcrumbCategory").text(product.category).attr("href", `index.html`);
  $("#breadcrumbProduct").text(product.name);

  $("#productName").text(product.name);
  $("#productCategory").text(product.category);
  $("#productPrice").text(formatPrice(product.price));
  $("#productDescription").text(product.description);
  $("#contactBtn").attr("onclick", `contactWhatsApp('${product.name.replace(/'/g, "\\'")}')`);

  renderGallery(product);
}

function renderGallery(product) {
  const $inner = $("#detailCarouselInner").empty();
  const $indicators = $("#detailCarouselIndicators").empty();
  const hasMultiple = product.images.length > 1;

  product.images.forEach((img, idx) => {
    $inner.append(`
      <div class="carousel-item ${idx === 0 ? "active" : ""}">
        <img src="${img}" alt="${product.name} foto ${idx + 1}" loading="lazy"
             onclick="openImagePreview(${JSON.stringify(product.images).replace(/"/g, "&quot;")}, ${idx})">
      </div>`);

    if (hasMultiple) {
      $indicators.append(`
        <button type="button" data-bs-target="#detailImageCarousel" data-bs-slide-to="${idx}" class="${idx === 0 ? "active" : ""}" aria-label="Gambar ${idx + 1}"></button>`);
    }
  });

  $("#detailCarouselPrev, #detailCarouselNext").toggleClass("d-none", !hasMultiple);
}

function renderNotFound() {
  $("#detailContent").html(`
    <div class="empty-state py-5">
      <i class="bi bi-search"></i>
      <h3>Produk tidak ditemukan</h3>
      <p>Produk yang Anda cari mungkin sudah tidak tersedia.</p>
      <a href="index.html" class="btn btn-accent mt-3">Kembali ke Produk</a>
    </div>`);
  $("#relatedSection").addClass("d-none");
}

/* ---------------------------------------------------------
   Related products
--------------------------------------------------------- */
function renderRelatedProducts(allProducts, currentProduct) {
  const sameCategory = allProducts.filter(
    (p) => p.category_slug === currentProduct.category_slug && p.id !== currentProduct.id
  );

  let related = sameCategory.slice(0, 4);

  if (related.length < 4) {
    const others = allProducts.filter(
      (p) => p.id !== currentProduct.id && !related.includes(p)
    );
    related = related.concat(others.slice(0, 4 - related.length));
  }

  const $grid = $("#relatedGrid").empty();
  related.forEach((p) => $grid.append(buildProductCard(p)));

  if (window.AOS) AOS.refreshHard();
}

function formatPrice(price) {
  return "Rp " + price.toLocaleString("id-ID");
}

/* ---------------------------------------------------------
   SEO dinamis untuk halaman detail
--------------------------------------------------------- */
function updatePageSEO(product) {
  const title = `${product.name} | Aisybina`;
  const description = `Informasi produk ${product.name} dari Aisybina, termasuk deskripsi dan detail produk ${product.category.toLowerCase()}.`;
  const url = `${SITE_URL}/detail.html?id=${product.id}`;
  const image = product.images[0];

  document.title = title;
  setMetaContent('meta[name="description"]', description);
  setMetaContent('meta[name="keywords"]', `${product.name}, ${product.category}, seragam sekolah, Aisybina`);
  setLinkHref('link[rel="canonical"]', url);

  setMetaContent('meta[property="og:title"]', title);
  setMetaContent('meta[property="og:description"]', description);
  setMetaContent('meta[property="og:url"]', url);
  setMetaContent('meta[property="og:image"]', image);

  setMetaContent('meta[name="twitter:title"]', title);
  setMetaContent('meta[name="twitter:description"]', description);
  setMetaContent('meta[name="twitter:image"]', image);

  updateProductJsonLd(product);
  updateBreadcrumbJsonLd(product);
}

function setMetaContent(selector, content) {
  const el = document.querySelector(selector);
  if (el) el.setAttribute("content", content);
}
function setLinkHref(selector, href) {
  const el = document.querySelector(selector);
  if (el) el.setAttribute("href", href);
}

function updateProductJsonLd(product) {
  const data = {
    "@context": "https://schema.org",
    "@type": "Product",
    name: product.name,
    image: product.images.map((img) => img),
    description: product.description,
    brand: {
      "@type": "Brand",
      name: "Aisybina",
    },
    offers: {
      "@type": "Offer",
      priceCurrency: "IDR",
      price: String(product.price),
      availability: "https://schema.org/InStock",
    },
  };

  document.getElementById("productJsonLd").textContent = JSON.stringify(data, null, 2);
}

function updateBreadcrumbJsonLd(product) {
  const data = {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    itemListElement: [
      { "@type": "ListItem", position: 1, name: "Beranda", item: `${SITE_URL}/index.html` },
      { "@type": "ListItem", position: 2, name: "Produk", item: `${SITE_URL}/index.html#katalog` },
      { "@type": "ListItem", position: 3, name: product.category, item: `${SITE_URL}/index.html?category=${product.category_slug}` },
      { "@type": "ListItem", position: 4, name: product.name, item: `${SITE_URL}/detail.html?id=${product.id}` },
    ],
  };

  document.getElementById("breadcrumbJsonLd").textContent = JSON.stringify(data, null, 2);
}

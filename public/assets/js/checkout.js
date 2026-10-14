/**
 * checkout.js
 * Tampilkan isi keranjang (localStorage), ubah qty, hapus, lalu kirim ke WhatsApp.
 */

function renderCart() {
  const cart = Cart.get();
  let total = 0;

  if (!cart.length) {
    $("#cart-list").html('<p class="text-muted">Keranjang masih kosong.</p>');
    $("#cart-total").text(formatPrice(0));
    $("#btn-checkout").prop("disabled", true);
    return;
  }

  $("#cart-list").html(
    cart
      .map((i) => {
        total += i.price * i.qty;
        return `
        <div class="d-flex align-items-center gap-3 border-bottom py-3 cart-item" data-key="${esc(i.key)}">
          <img src="${esc(i.image)}" alt="${esc(i.name)}" width="80" height="80" style="object-fit:cover;border-radius:8px;">
          <div class="flex-grow-1">
            <b>${esc(i.name)}</b><br>
            <small class="text-muted">${esc(i.options.map((o) => o.label).join(", "))}</small><br>
            ${formatPrice(i.price)}
          </div>
          <div class="text-end">
            <div class="mb-2">
              <button class="btn btn-outline-secondary btn-sm minus">-</button>
              <span class="px-2">${i.qty}</span>
              <button class="btn btn-outline-secondary btn-sm plus">+</button>
            </div>
            <button class="btn btn-link btn-sm text-danger remove">Hapus</button>
          </div>
        </div>`;
      })
      .join("")
  );

  $("#cart-total").text(formatPrice(total));
  $("#btn-checkout").prop("disabled", false);
}

// ubah satu item di keranjang lalu render ulang
function updateItem(el, fn) {
  const key = $(el).closest(".cart-item").data("key");
  const cart = Cart.get();
  const item = cart.find((i) => i.key === key);
  if (item) fn(item);
  Cart.save(cart);
  renderCart();
}

$(function () {
  renderCart();

  $(document).on("click", ".plus", function () { updateItem(this, (i) => i.qty++); });
  $(document).on("click", ".minus", function () { updateItem(this, (i) => (i.qty = Math.max(1, i.qty - 1))); });
  $(document).on("click", ".remove", function () {
    const key = $(this).closest(".cart-item").data("key");
    Cart.save(Cart.get().filter((i) => i.key !== key));
    renderCart();
  });

  $("#btn-checkout").on("click", () => Cart.sendWA(Cart.get()));
});
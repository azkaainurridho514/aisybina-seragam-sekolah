

const esc = (s) =>
  String(s ?? "").replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));

const Cart = {
  get() {
    try { return JSON.parse(localStorage.getItem("cart")) || []; } catch { return []; }
  },

  save(cart) {
    localStorage.setItem("cart", JSON.stringify(cart));
    this.updateBadge();
  },

  add(item) {
    const cart = this.get();
    item.key = item.id + "|" + item.options.map((o) => o.id).sort().join(",");
    const found = cart.find((i) => i.key === item.key);
    found ? (found.qty += item.qty) : cart.push(item);
    this.save(cart);
  },

  updateBadge() {
    $("#cart-count").text(this.get().reduce((sum, i) => sum + i.qty, 0));
  },

  sendWA(items) {
    Swal.fire({
      title: "Data Pemesan",
      html: `<input id="c-name" class="swal2-input" placeholder="Nama">
             <textarea id="c-address" class="swal2-textarea" placeholder="Alamat"></textarea>`,
      showCancelButton: true,
      confirmButtonText: "Kirim ke WhatsApp",
      cancelButtonText: "Batal",
      confirmButtonColor: "#1b3a5c",
      preConfirm: () => {
        const name = $("#c-name").val().trim();
        const address = $("#c-address").val().trim();
        if (!name || !address) {
          Swal.showValidationMessage("Nama dan alamat wajib diisi");
          return false;
        }
        return { name, address };
      },
    }).then((r) => {
      if (!r.isConfirmed) return;

      let total = 0;
      let msg = "Halo, saya ingin memesan:\n\n";
      items.forEach((i, n) => {
        const sub = i.price * i.qty;
        total += sub;
        msg += `${n + 1}. ${i.name}\n`;
        if (i.options.length) msg += `   ${i.options.map((o) => o.label).join(", ")}\n`;
        msg += `   ${i.qty} x ${formatPrice(i.price)} = ${formatPrice(sub)}\n`;
      });
      msg += `\nTotal: ${formatPrice(total)}\n\nNama: ${r.value.name}\nAlamat: ${r.value.address}`;

      const number = $('meta[name="wa-number"]').attr("content").replace(/\D/g, "");
      window.location.href = `https://wa.me/${number}?text=${encodeURIComponent(msg)}`;
    });
  },
};

$(function () { Cart.updateBadge(); });
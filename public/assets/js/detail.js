
$(function () {
  $("#relatedGrid").html(related.map(buildProductCard).join(""));
  if (window.AOS) AOS.refreshHard();

  $("#qty-plus").on("click", () => $("#qty").text(+$("#qty").text() + 1));
  $("#qty-minus").on("click", () => $("#qty").text(Math.max(1, +$("#qty").text() - 1)));

  $("#btn-cart").on("click", function () {
    const item = buildItem();
    if (!item) return;
    Cart.add(item);
    Swal.fire({ icon: "success", title: "Masuk keranjang", timer: 1200, showConfirmButton: false });
  });

  $("#btn-wa").on("click", function () {
    const item = buildItem();
    if (item) Cart.sendWA([item]);
  });
});

function buildItem() {
  const options = [];
  $(".option-item:checked").each(function () {
    options.push({ id: $(this).val(), label: $(this).data("label") });
  });

  if (options.length < $(".option-group").length) {
    Swal.fire("Pilih opsi", "Lengkapi semua opsi terlebih dahulu", "warning");
    return null;
  }

  return { ...product, qty: parseInt($("#qty").text()), options };
}
$(document).ready(function () {
  let currentSearch = "";

  function loadProducts(page = 1, search = "") {
    const sort = $("#sort").val();
    const order = $("select[name='order']").val();
    currentSearch = search;

    $.get("fetch_products.php", { page, sort, order, search }, function (data) {
      const parsed = JSON.parse(data);
      $("#product-list").html(parsed.products);
      $("#pagination-container").html(parsed.pagination);
    });
  }

  loadProducts();

  $(document).on("click", ".pagination-link", function (e) {
    e.preventDefault();
    const page = $(this).data("page");
    loadProducts(page, currentSearch);
  });

  $("#sort, select[name='order']").on("change", function () {
    loadProducts(1, currentSearch);
  });

  $("#search-bar").on("keyup", function () {
    const searchTerm = $(this).val().toLowerCase();
    loadProducts(1, searchTerm);
  });

  $(document).on("click", ".delete-btn", function () {
    if (!confirm("Yakin mau hapus item ini?")) return;

    const id = $(this).data("id");

    $.post(
      "delete_product.php",
      { id },
      function (response) {
        if (response.success) {
          const page = $(".pagination-link.active").data("page") || 1;
          const search = $("#search-bar").val().toLowerCase();
          loadProducts(page, search);
        } else {
          alert("Gagal menghapus produk: " + response.message);
        }
      },
      "json"
    );
  });
});

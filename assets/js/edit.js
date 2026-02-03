$(document).on("click", ".edit-btn", function () {
  const productId = $(this).data("id");

  $.get("get_edit_form.php", { id: productId }, function (data) {
    $("#edit-form-container").html(data);
    $("#edit-modal").fadeIn();
  });
});

$(document).on("click", ".close", function () {
  $("#edit-modal").fadeOut();
});

$(document).on("submit", "#edit-product-form", function (e) {
  e.preventDefault();
  const formData = new FormData(this);

  $.ajax({
    url: "edit_handler.php",
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    success: function () {
      $("#edit-modal").fadeOut();
      if (typeof loadProducts === "function") {
        const currentPage = $(".pagination-link.active").data("page") || 1;
        const currentSearch = $("#search-bar").val().toLowerCase();
        loadProducts(currentPage, currentSearch);
      } else {
        location.reload();
      }
    },
  });
});

$(document).on("click", "#add-item-btn", function () {
  $.get("get_add_form.php", function (data) {
    $("#add-form-container").html(data);
    $("#add-modal").fadeIn();
  });
});

$(document).on("click", ".close", function () {
  $(this).closest(".modal").fadeOut();
});

$(document).on("submit", "#add-product-form", function (e) {
  e.preventDefault();
  const formData = new FormData(this);
  formData.append("add", "1");

  $.ajax({
    url: "index.php",
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    success: function () {
      $("#add-modal").fadeOut();
      if (typeof loadProducts === "function") {
        const currentPage = $(".pagination-link.active").data("page") || 1;
        const currentSearch = $("#search-bar").val().toLowerCase();
        loadProducts(currentPage, currentSearch);
      } else {
        location.reload();
      }
    },
  });
});

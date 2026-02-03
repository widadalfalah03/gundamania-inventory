$(document).on("click", ".buy-btn", function () {
  const productId = $(this).data("id");

  $.post("buy.php", { id: productId }, function (response) {
    alert(response.message);
    if (response.success) {
      location.reload();
    }
  }, "json");
});

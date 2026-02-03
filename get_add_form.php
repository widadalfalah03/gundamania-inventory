<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION["role"]) || $_SESSION["role"] !== 'admin') {
    die("Unauthorized.");
}
?>

<form id="add-product-form" method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label for="add-name">Name</label>
        <input type="text" id="add-name" name="name" required>
    </div>

    <div class="form-group">
        <label for="add-price">Price</label>
        <input type="text" id="add-price" name="price" required>
    </div>

    <div class="form-group">
        <label for="add-stock">Stock</label>
        <input type="text" id="add-stock" name="stock" required>
    </div>

    <div class="form-group">
        <label for="add-sold">Sold</label>
        <input type="text" id="add-sold" name="sold" required>
    </div>

    <div class="form-group">
        <label for="add-image">Image</label>
        <input type="file" id="add-image" name="image" required>
    </div>

    <button type="submit" name="add" class="update-btn">Add</button>
</form>

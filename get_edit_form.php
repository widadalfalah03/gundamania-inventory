<?php
require_once "Database.php";
require_once "Product.php";

$db = new Database();
$pdo = $db->getConnection();
$productObj = new Product($pdo);

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = $_GET['id'];
$product = $productObj->getById($id);

if (!$product) {
    die("Produk tidak ditemukan.");
}
?>

<form id="edit-product-form" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $product['id'] ?>">

    <div class="form-group">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
    </div>

    <div class="form-group">
        <label for="price">Price</label>
        <input type="text" id="price" name="price" value="<?= htmlspecialchars($product['price']) ?>" required>
    </div>

    <div class="form-group">
        <label for="stock">Stock</label>
        <input type="text" id="stock" name="stock" value="<?= htmlspecialchars($product['stock']) ?>" required>
    </div>

    <div class="form-group">
        <label for="sold">Sold</label>
        <input type="text" id="sold" name="sold" value="<?= htmlspecialchars($product['sold']) ?>" required>
    </div>

    <div class="form-group">
        <label for="image">Image</label>
        <input type="file" id="image" name="image">
    </div>

    <button type="submit" class="update-btn">Update</button>
</form>


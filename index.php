<?php
session_start();
require_once "Database.php";
require_once "Product.php";

$db = new Database();
$pdo = $db->getConnection();
$productObj = new Product($pdo);

if (!isset($_SESSION["loggedin"]) && isset($_COOKIE["remember_token"])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE remember_token = ?");
    $stmt->execute([$_COOKIE["remember_token"]]);
    $user = $stmt->fetch();
    if ($user) {
        $_SESSION["loggedin"] = true;
        $_SESSION["username"] = $user["username"];
    }
}

if (isset($_POST["theme"])) {
    setcookie("theme", $_POST["theme"], time() + (86400 * 30), "/");
    $_COOKIE["theme"] = $_POST["theme"]; 
}
$theme = $_COOKIE["theme"] ?? "dark";

$itemsPerPage = 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $itemsPerPage;

$sortKey = $_GET['sort'] ?? 'id';
$order = $_GET['order'] ?? 'asc';



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $productObj->add($_POST, $_FILES['image']);
    } elseif (isset($_POST['delete'])) {
        $productObj->delete($_POST['delete']);
    }
    header("Location: index.php?page=$page&sort=$sortKey&order=$order");
    exit;
}

$totalProducts = count($productObj->getAll());
$totalPages = ceil($totalProducts / $itemsPerPage);
$products = $productObj->getByPage($sortKey, $order, $itemsPerPage, $offset);


?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GundaMania</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/<?= $theme === 'light' ? 'light' : 'styles' ?>.css?v=<?= time() ?>">
</head>
<body>

    <img src="assets/images/left-image.jpg" class="floating-image left">

    <img src="assets/images/right-image.jpg" class="floating-image right">

    <div class="container">

    <div style="display: flex; justify-content: space-between; align-items: center;">
        
    <form method="POST" id="theme-form" style="display: flex; align-items: center;">
        <label for="theme" style="margin-right: 5px;">Theme:</label>
        <select name="theme" id="theme">
            <option value="light" <?= $theme == "light" ? "selected" : "" ?>>Light</option>
            <option value="dark" <?= $theme == "dark" ? "selected" : "" ?>>Dark</option>
        </select>
    </form>

        
        <div>
            <?php if (isset($_SESSION["loggedin"])): ?>
                <form method="post" action="logout.php" style="display:inline;">
                    <button type="submit" style="background-color: red; color: white; padding: 8px 15px; border: none; border-radius: 5px;">Log Out</button>
                </form>
            <?php else: ?>
                <a href="login.php" style="background-color: blue; color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none;">Login</a>
            <?php endif; ?>
        </div>
    </div>

        <h1>GundaMania</h1>
        
        <div class="search-container">
            <div class="search-box">
            <input id="search-bar" type="text" placeholder="Search for Products...">
            </div>
        </div>

        <?php if (isset($_SESSION["role"]) && $_SESSION["role"] === 'admin'): ?>
            <div style="text-align: center; margin: 30px 0;">
                <button id="add-item-btn" class="add-btn">Add New Product</button>
            </div>
        <?php endif; ?>

        <form method="get">
            <label for="sort">Sort By:</label>
            <select name="sort" id="sort">
                <option value="latest" <?= ($sortKey == 'latest') ? 'selected' : '' ?>>Latest</option>
                <option value="name" <?= ($sortKey == 'name') ? 'selected' : '' ?>>Name</option>
                <option value="price" <?= ($sortKey == 'price') ? 'selected' : '' ?>>Price</option>
                <option value="stock" <?= ($sortKey == 'stock') ? 'selected' : '' ?>>Stock</option>
                <option value="sold" <?= ($sortKey == 'sold') ? 'selected' : '' ?>>Sold</option>
            </select>
            <select name="order">
                <option value="asc" <?= ($order == 'asc') ? 'selected' : '' ?>>Ascending</option>
                <option value="desc" <?= ($order == 'desc') ? 'selected' : '' ?>>Descending</option>
            </select>
        </form>

        <div class="products-container" id="product-list">

        </div>

        <div class="pagination" id="pagination-container">

        </div>

<div id="edit-modal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close">&times;</span>
    <div id="edit-form-container">Loading...</div>
  </div>
</div>

<div id="add-modal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close">&times;</span>
    <div id="add-form-container">Loading...</div>
  </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="assets/js/pagination.js"></script>
<script src="assets/js/theme.js"></script>
<script src="assets/js/buy.js"></script>
<script src="assets/js/edit.js"></script>

</body>
</html>

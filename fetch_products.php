<?php
session_start();
require_once "Database.php";
require_once "Product.php";

$db = new Database();
$pdo = $db->getConnection();
$productObj = new Product($pdo);

$itemsPerPage = 12;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $itemsPerPage;

$sortKey = $_GET['sort'] ?? 'id';
$order = $_GET['order'] ?? 'asc';

if ($sortKey == 'latest') {
    $sortKey = 'created_at';
}

$search = $_GET['search'] ?? '';
$search = strtolower($search);

$allProducts = $productObj->getAll();
if ($search) {
    $allProducts = array_filter($allProducts, function ($product) use ($search) {
        return strpos(strtolower($product['name']), $search) !== false;
    });
}

usort($allProducts, function ($a, $b) use ($sortKey, $order) {
    $valA = $a[$sortKey];
    $valB = $b[$sortKey];
    if (is_numeric($valA) && is_numeric($valB)) {
        return $order === 'asc' ? $valA - $valB : $valB - $valA;
    }
    return $order === 'asc' ? strcmp($valA, $valB) : strcmp($valB, $valA);
});

$totalProducts = count($allProducts);
$totalPages = ceil($totalProducts / $itemsPerPage);
$products = array_slice($allProducts, $offset, $itemsPerPage);

ob_start();
foreach ($products as $product): ?>
    <div class="product">
        <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        <h3><?= htmlspecialchars($product['name']) ?></h3>
        <?php if ($product['stock'] > 0): ?>
            <p class="status ready">Ready</p>
            <p class="price">Rp<?= number_format($product['price']) ?></p>
            <p class="stock-info">Stock: <?= $product['stock'] ?></p>
        <?php else: ?>
            <p class="status out-of-stock">Out of Stock</p>
        <?php endif; ?>
        <p class="sold-info">Sold: <?= number_format($product['sold']) ?></p>
        <?php if (isset($_SESSION["role"]) && $_SESSION["role"] === 'admin'): ?>
            <button class="delete-btn" data-id="<?= $product['id'] ?>">Delete</button>
            <button class="edit-btn" data-id="<?= $product['id'] ?>">Edit</button>
        <?php elseif ($product['stock'] > 0): ?>
            <button class="buy-btn" data-id="<?= $product['id'] ?>">Buy</button>
        <?php endif; ?>
    </div>
<?php endforeach;
$productHtml = ob_get_clean();

ob_start();
?>
<?php if ($totalPages > 1): ?>
    <?php if ($page > 1): ?>
        <a href="#" class="pagination-link" data-page="<?= $page - 1 ?>">&laquo; Prev</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="#" class="pagination-link <?= ($i === $page) ? 'active' : '' ?>" data-page="<?= $i ?>"><?= $i ?></a>
    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>
        <a href="#" class="pagination-link" data-page="<?= $page + 1 ?>">Next &raquo;</a>
    <?php endif; ?>
<?php endif; ?>
<?php
$paginationHtml = ob_get_clean();

echo json_encode([
    'products' => $productHtml,
    'pagination' => $paginationHtml
]);


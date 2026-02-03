<?php
session_start();
require_once "Database.php";
require_once "Product.php";

header('Content-Type: application/json');

if (!isset($_SESSION["loggedin"])) {
    echo json_encode(["success" => false, "message" => "Silakan login untuk membeli item!"]);
    exit;
}

$id = $_POST["id"] ?? 0;

$db = new Database();
$pdo = $db->getConnection();
$productObj = new Product($pdo);

$product = $productObj->getById($id);

if ($product && $product['stock'] > 0) {
    $newStock = $product['stock'] - 1;
    $newSold = $product['sold'] + 1;

    $stmt = $pdo->prepare("UPDATE gundam SET stock = ?, sold = ? WHERE id = ?");
    $stmt->execute([$newStock, $newSold, $id]);

    echo json_encode(["success" => true, "message" => "Pembelian berhasil!"]);
} else {
    echo json_encode(["success" => false, "message" => "Stok tidak tersedia!"]);
}

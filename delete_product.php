<?php
require_once "Database.php";
require_once "Product.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $db = new Database();
    $pdo = $db->getConnection();
    $productObj = new Product($pdo);

    $productObj->delete($_POST['id']);
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}

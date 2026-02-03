<?php
require_once "Database.php";
require_once "Product.php";

$db = new Database();
$pdo = $db->getConnection();
$productObj = new Product($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productObj->update($_POST, $_FILES['image']);
    echo "success";
}

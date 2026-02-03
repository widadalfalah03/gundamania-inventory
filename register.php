<?php
require_once "Database.php";
$db = new Database();
$pdo = $db->getConnection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $password]);

    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/css/auth.css">
    <title>Register</title>
</head>
<body>
    <form method="POST">
        <h2 style="text-align:center;">Register</h2>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
        <a href="login.php">Sudah punya akun? Login</a>
        <div style="display: flex; justify-content: flex-start; margin-top: 10px;">
        <a href="index.php" class="back-btn">Back</a>
    </form>
</body>
</html>

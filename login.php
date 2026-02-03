<?php
session_start();
require_once "Database.php";
$db = new Database();
$pdo = $db->getConnection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {
        if (isset($_POST['remember'])) {
            $token = bin2hex(random_bytes(32));
            setcookie("remember_token", $token, time() + (86400 * 30), "/");
            $stmt = $pdo->prepare("UPDATE users SET remember_token = ? WHERE username = ?");
            $stmt->execute([$token, $username]);
        }        
        $_SESSION["loggedin"] = true;
        $_SESSION["username"] = $username;
        $_SESSION["role"] = $user["role"];
        header("Location: index.php");
        exit;
    } else {
        $error = "Login gagal!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/css/auth.css">
    <title>Login</title>
</head>
<body>
    <form method="POST">
        <h2 style="text-align:center;">Login</h2>
        <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <label><input type="checkbox" name="remember"> Ingat saya</label>
        <button type="submit">Login</button>
        <a href="register.php">Belum punya akun? Daftar</a>
        <div style="display: flex; justify-content: flex-start; margin-top: 10px;">
        <a href="index.php" class="back-btn">Back</a>
    </form>
    
</body>
</html>

<?php
session_start();
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $query = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $query->execute([$email]);
    $user = $query->fetch();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user"] = $user;
        header("Location: index.php");
        exit;
    } else {
        $error = "ایمیل یا رمز عبور اشتباه است.";
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ورود | وکیل من</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
<div class="auth-container">
    <h2>ورود</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <label>ایمیل:</label>
        <input type="email" name="email" required>

        <label>رمز عبور:</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn-primary">ورود</button>
    </form>

    <div class="google-login">
        <a href="google_login.php" class="btn-google">
            <img src="assets/images/google.png" alt=""> ورود با گوگل
        </a>
    </div>

    <p>حساب ندارید؟ <a href="register.php">ثبت نام کنید</a></p>
</div>
</body>
</html>


<?php
session_start();
require_once 'config/config.php'; // فایل اتصال به دیتابیس

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $query = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    if ($query->execute([$name, $email, $password])) {
        header("Location: login.php?registered=1");
        exit;
    } else {
        $error = "خطا در ثبت اطلاعات. لطفاً دوباره تلاش کنید.";
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ثبت نام | وکیل من</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
<div class="auth-container">
    <h2>ثبت نام</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <label>نام کامل:</label>
        <input type="text" name="name" required>

        <label>ایمیل:</label>
        <input type="email" name="email" required>

        <label>رمز عبور:</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn-primary">ثبت نام</button>
    </form>

    <div class="google-login">
        <a href="google_login.php" class="btn-google">
            <img src="assets/images/google.png" alt=""> ثبت نام با گوگل
        </a>
    </div>

    <p>قبلاً حساب دارید؟ <a href="login.php">وارد شوید</a></p>
</div>
</body>
</html>


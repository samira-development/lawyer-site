<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('SECURE_ACCESS', true);
require_once __DIR__ . '/php/db.php'; // db.php باید تابع getConnection() داشته باشد

// تابع پاکسازی داده‌ها
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

$errors = [];
$success = false;

// بررسی ارسال فرم
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name  = sanitize($_POST['last_name'] ?? '');
    $phone      = sanitize($_POST['phone'] ?? '');
    $email      = sanitize($_POST['email'] ?? '');
    $subject    = sanitize($_POST['subject'] ?? '');
    $message    = sanitize($_POST['message'] ?? '');

    // اعتبارسنجی
    if (empty($first_name)) $errors[] = "نام الزامی است.";
    if (empty($last_name))  $errors[] = "نام خانوادگی الزامی است.";
    if (!preg_match('/^09[0-9]{9}$/', $phone)) $errors[] = "شماره تماس معتبر نیست.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "ایمیل معتبر نیست.";
    if (empty($subject)) $errors[] = "موضوع پیام الزامی است.";
    if (empty($message)) $errors[] = "متن پیام الزامی است.";

    if (empty($errors)) {
        try {
            $pdo = getConnection(); // گرفتن اتصال PDO از db.php
            $stmt = $pdo->prepare("
                INSERT INTO contact_messages (name, email, message, phone, subject)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                "$first_name $last_name",
                $email,
                $message,
                $phone,
                $subject
            ]);
            $success = true;
        } catch (PDOException $e) {
            $errors[] = "خطا در ثبت پیام: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تماس با وکیل رسمی</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- فونت و آیکون‌ها -->
    <link rel="stylesheet" href="fontawesome/css/all.min.css">
    <!-- استایل فرم‌ها -->
    <link rel="stylesheet" href="css/kamaDatepicker.min.css">
    <link rel="stylesheet" href="css/reservation.css">
</head>
<body>

<div class="container">
    <section class="r-section">
        <h2><i class="fas fa-user"></i> فرم تماس با وکیل</h2>

        <!-- نمایش خطا یا موفقیت با inline style -->
        <?php if (!empty($errors)): ?>
            <div class="message error" style="display: block;">
                <strong>❌ خطا در ارسال فرم:</strong>
                <ul>
                    <?php foreach($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php elseif ($success): ?>
            <div class="message success" style="display: block;">
                ✅ پیام شما با موفقیت ارسال شد.
                <p>از اعتماد شما سپاسگزاریم.</p>
            </div>
        <?php endif; ?>

        <!-- فرم تماس -->
        <form method="POST" class="reservation-form">
            <label for="first_name">نام:</label>
            <input type="text" id="first_name" name="first_name" class="input" required>

            <label for="last_name">نام خانوادگی:</label>
            <input type="text" id="last_name" name="last_name" class="input" required>

            <label for="phone">شماره تماس:</label>
            <input type="tel" id="phone" name="phone" class="input" required pattern="09[0-9]{9}" placeholder="مثلاً: 09123456789">

            <label for="email">ایمیل:</label>
            <input type="email" id="email" name="email" class="input" required>

            <label for="subject">موضوع:</label>
            <select id="subject" name="subject" class="input" required>
                <option value="">انتخاب کنید...</option>
                <option value="حقوقی">حقوقی</option>
                <option value="کیفری">کیفری</option>
                <option value="خانواده">خانواده</option>
                <option value="ملکی">ملکی</option>
                <option value="قراردادها">قراردادها</option>
                <option value="سایر">سایر</option>
            </select>

            <label for="message">پیام شما:</label>
            <textarea id="message" name="message" rows="5" class="input" required></textarea>

            <button type="submit" class="btn btn-primary">ارسال پیام</button>
        </form>
    </section>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>

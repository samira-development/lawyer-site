<?php
require_once __DIR__ . '/../vendor/autoload.php'; // بارگذاری خودکار کلاس‌ها

const SECURE_ACCESS = true;
require_once 'db.php'; // اگر بخوای پیام‌ها رو ذخیره کنی

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// دریافت و پاکسازی داده‌ها
$name    = htmlspecialchars(trim($_POST['name']));
$email   = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
$message = htmlspecialchars(trim($_POST['message']));

// اعتبارسنجی اولیه
if (!$name || !$email || !$message) {
    header("Location: ../contact.php?error=invalid");
    exit;
}

try {
    // تنظیمات ایمیل
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = 'mail.yourdomain.ir'; // هاست ایمیل داخلی
    $mail->SMTPAuth   = true;
    $mail->Username   = 'info@yourdomain.ir'; // ایمیل فرستنده
    $mail->Password   = 'yourpassword';       // رمز عبور ایمیل
    $mail->SMTPSecure = 'ssl';
    $mail->Port       = 465;

    $mail->setFrom('info@yourdomain.ir', 'سایت حقوقی');
    $mail->addAddress('lawyer@yourdomain.ir', 'وکیل');
    $mail->Subject = 'پیام جدید از فرم تماس';
    $mail->Body    = "نام: $name\nایمیل: $email\nپیام:\n$message";

    $mail->send();

    // ذخیره در دیتابیس (اختیاری)
    $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $message]);

    header("Location: ../contact.php?success=1");
} catch (Exception $e) {
    error_log("خطا در ارسال ایمیل: " . $mail->ErrorInfo);
    header("Location: ../contact.php?error=sendfail");
}
?>
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// === بارگذاری Composer ===
require __DIR__ . '/../vendor/autoload.php';

// === تعریف ثابت امنیتی برای db.php ===
define('SECURE_ACCESS', true);
require __DIR__ . '/db.php';  // مسیر به فایل db.php

// بررسی اتصال PDO
if (!isset($pdo)) {
    die('❌ متغیر $pdo ساخته نشده است!');
}

// بررسی متد ارسال
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../reservation.php?error=درخواست نامعتبر');
    exit;
}

// دریافت و پاک‌سازی داده‌ها
$meeting_type  = $_POST['meeting_type'] ?? '';
$name          = trim($_POST['name'] ?? '');
$phone         = trim($_POST['phone'] ?? '');
$meeting_date  = trim($_POST['meeting_date'] ?? '');
$meeting_time  = trim($_POST['meeting_time'] ?? '');
$notes         = trim($_POST['notes'] ?? '');

// اعتبارسنجی اولیه
if (!$meeting_type || !$name || !$phone || !$meeting_date || !$meeting_time) {
    header('Location: ../reservation.php?error=لطفاً تمام فیلدهای الزامی را پر کنید');
    exit;
}

// تبدیل اعداد فارسی به انگلیسی
$phone = strtr($phone, [
    '۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4',
    '۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9'
]);

// اعتبارسنجی شماره تماس فقط عدد و 10 یا 11 رقم
if (!preg_match('/^\d{10,11}$/', $phone)) {
    header('Location: ../reservation.php?error=شماره تماس معتبر نیست');
    exit;
}

// ترکیب تاریخ و ساعت
$datetime = $meeting_date . ' ' . $meeting_time;

// ذخیره در دیتابیس
try {
    $stmt = $pdo->prepare("INSERT INTO reservations (meeting_type, name, phone, date, notes) VALUES (:meeting_type, :name, :phone, :date, :notes)");
    $stmt->execute([
        ':meeting_type' => $meeting_type,
        ':name'         => $name,
        ':phone'        => $phone,
        ':date'         => $datetime,
        ':notes'        => $notes
    ]);
} catch (PDOException $e) {
    header('Location: ../reservation.php?error=خطا در ذخیره اطلاعات');
    exit;
}

// ارسال ایمیل با PHPMailer
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'your-email@gmail.com';       // ایمیل شما
    $mail->Password   = 'your-app-password';          // رمز عبور اپلیکیشن
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('your-email@gmail.com', 'رزرو ملاقات');
    $mail->addAddress('admin@example.com', 'مدیر سایت'); // گیرنده ایمیل

    $mail->Subject = 'درخواست رزرو جدید';
    $mail->Body    =
        "نوع ملاقات: $meeting_type\n" .
        "نام: $name\n" .
        "شماره تماس: $phone\n" .
        "تاریخ و ساعت: $datetime\n" .
        "توضیحات:\n$notes";

    $mail->send();
    header('Location: ../reservation.php?success=درخواست شما با موفقیت ثبت شد');
    exit;
} catch (Exception $e) {
    header('Location: ../reservation.php?error=خطا در ارسال ایمیل: ' . $mail->ErrorInfo);
    exit;
}

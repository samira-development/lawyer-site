<?php
require_once '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$email = $_POST['email'] ?? '';
$name  = $_POST['name'] ?? '';
$reply = $_POST['reply'] ?? '';

if (!$email || !$name || !$reply) {
    header("Location: dashboard.php?error=missing_reply");
    exit;
}

try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = 'mail.yourdomain.ir';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'info@yourdomain.ir';
    $mail->Password   = 'yourpassword';
    $mail->SMTPSecure = 'ssl';
    $mail->Port       = 465;

    $mail->setFrom('info@yourdomain.ir', 'سایت حقوقی');
    $mail->addAddress($email, $name);
    $mail->Subject = 'پاسخ به پیام شما';
    $mail->Body    = $reply;

    $mail->send();
    header("Location: dashboard.php?replied=1");
} catch (Exception $e) {
    error_log("خطا در ارسال پاسخ: " . $mail->ErrorInfo);
    header("Location: dashboard.php?error=sendfail");
}

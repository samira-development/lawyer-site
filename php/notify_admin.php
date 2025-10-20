<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/vendor/autoload.php'; // اگر PHPMailer را نصب کرده باشی

// ارسال ایمیل
function sendEmail($to, $subject, $body) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = 'tls';
        $mail->Port = SMTP_PORT;

        $mail->setFrom(SMTP_USER, 'سایت وکالت');
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("خطا در ارسال ایمیل: {$mail->ErrorInfo}");
        return false;
    }
}

// ارسال پیامک
function sendSMS($to, $message) {
    // نمونه ساده با فرض API سرویس پیامک
    $url = "https://api.sms-service.com/send?apikey=" . SMS_API_KEY;
    $data = [
        'to' => $to,
        'sender' => SMS_SENDER,
        'message' => $message
    ];
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}
?>

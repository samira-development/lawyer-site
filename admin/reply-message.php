
<?php
const SECURE_ACCESS = true;
require_once '../php/db.php';
require_once '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$error = '';
$success = false;

$recipient_email = $_POST['email'] ?? '';
$recipient_name  = $_POST['name'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_subject'], $_POST['reply_message'])) {
    $subject = trim($_POST['reply_subject']);
    $message = trim($_POST['reply_message']);

    if (empty($subject) || empty($message)) {
        $error = 'موضوع و متن پاسخ الزامی هستند.';
    } else {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.example.com'; // 🔧 آدرس SMTP واقعی
            $mail->SMTPAuth   = true;
            $mail->Username   = 'your@email.com';   // 🔧 ایمیل فرستنده
            $mail->Password   = 'your_password';    // 🔧 رمز عبور ایمیل
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('your@email.com', 'وکیل رسمی'); // 🔧 نام فرستنده
            $mail->addAddress($recipient_email, $recipient_name);

            $mail->Subject = $subject;
            $mail->Body    = $message;

            $mail->send();
            $success = true;
        } catch (Exception $e) {
            $error = 'ارسال ایمیل با خطا مواجه شد: ' . $mail->ErrorInfo;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>پاسخ به پیام</title>
  <link rel="stylesheet" href="../css/style.css">
  <style>
    body { font-family: Vazirmatn, sans-serif; padding: 20px; background: #f9f9f9; }
    form { max-width: 600px; margin: auto; background: #fff; padding: 20px; border: 1px solid #ccc; }
    input, textarea, button { width: 100%; margin-bottom: 10px; padding: 8px; font-family: inherit; }
    .error { color: red; margin-bottom: 10px; }
    .success { color: green; margin-bottom: 10px; }
  </style>
</head>
<body>

<h2>✉ پاسخ به <?= htmlspecialchars($recipient_name) ?></h2>

<?php if ($error): ?>
  <div class="error"><?= $error ?></div>
<?php elseif ($success): ?>
  <div class="success">✅ پاسخ با موفقیت ارسال شد.</div>
<?php endif; ?>

<form method="post">
  <input type="hidden" name="email" value="<?= htmlspecialchars($recipient_email) ?>">
  <input type="hidden" name="name" value="<?= htmlspecialchars($recipient_name) ?>">

  <label>موضوع پاسخ:</label>
  <input type="text" name="reply_subject" required>

  <label>متن پاسخ:</label>
  <textarea name="reply_message" rows="6" required></textarea>

  <button type="submit">📤 ارسال پاسخ</button>
</form>

</body>
</html>
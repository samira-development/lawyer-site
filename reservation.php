<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('SECURE_ACCESS', true);
require_once __DIR__ . '/php/db.php';
require_once __DIR__ . '/config/config.php';

// اتصال به دیتابیس
$pdo = getConnection();

$errors = [];
$success = false;

// دریافت اسلات‌های آزاد
$slots_stmt = $pdo->query("SELECT * FROM available_slots WHERE is_reserved = 0 ORDER BY date_gregorian, time_slot");
$available_slots = $slots_stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slot_id       = intval($_POST['slot_id'] ?? 0);
    $meeting_type  = htmlspecialchars(trim($_POST['meeting_type'] ?? ''));
    $name          = htmlspecialchars(trim($_POST['name'] ?? ''));
    $phone         = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $notes         = htmlspecialchars(trim($_POST['notes'] ?? ''));

    if (empty($slot_id)) $errors[] = "لطفاً تاریخ و ساعت را انتخاب کنید.";
    if (empty($meeting_type)) $errors[] = "نوع مشاوره الزامی است.";
    if (empty($name)) $errors[] = "نام کامل الزامی است.";
    if (!preg_match('/^09[0-9]{9}$/', $phone)) $errors[] = "شماره تماس معتبر نیست.";

    if (empty($errors)) {
        try {
            // بررسی اینکه اسلات هنوز آزاد است
            $stmt = $pdo->prepare("SELECT * FROM available_slots WHERE id = ? AND is_reserved = 0");
            $stmt->execute([$slot_id]);
            $slot = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$slot) {
                $errors[] = "این زمان قبلاً رزرو شده است.";
            } else {
                // ذخیره رزرو در جدول reservations
                $stmt = $pdo->prepare("
                    INSERT INTO reservations (meeting_type, name, phone, meeting_date, meeting_time, notes)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $meeting_type,
                    $name,
                    $phone,
                    $slot['date_gregorian'],
                    $slot['time_slot'],
                    $notes
                ]);

                // بروزرسانی اسلات به رزرو شده
                $stmt = $pdo->prepare("UPDATE available_slots SET is_reserved = 1 WHERE id = ?");
                $stmt->execute([$slot_id]);

                $success = true;

                // ارسال ایمیل/پیامک
                $user_email_subject = "تأیید رزرو";
                $user_email_body = MSG_USER_CONFIRM . "\nتاریخ: {$slot['date_jalali']} - {$slot['time_slot']}";

                $admin_email_subject = "رزرو جدید ثبت شد";
                $admin_email_body = MSG_ADMIN_NOTIFY . "\nکاربر: $name\nشماره تماس: $phone\nتاریخ: {$slot['date_jalali']} - {$slot['time_slot']}";

                // ایمیل به کاربر و مدیر (PHPMailer یا mail() ساده)
                mail($name . '@example.com', $user_email_subject, $user_email_body); // مثال ساده
                mail(ADMIN_EMAIL, $admin_email_subject, $admin_email_body);

                // بروزرسانی لیست اسلات‌ها برای فرم بعدی
                $slots_stmt = $pdo->query("SELECT * FROM available_slots WHERE is_reserved = 0 ORDER BY date_gregorian, time_slot");
                $available_slots = $slots_stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        } catch (PDOException $e) {
            $errors[] = "خطا در ثبت رزرو: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>رزرو وقت ملاقات</title>
    <link rel="stylesheet" href="css/reservation.css">
</head>
<body>
<h2>📅 رزرو وقت ملاقات</h2>

<?php if ($errors): ?>
    <div class="message error show">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php elseif ($success): ?>
    <div class="message success show">
        ✅ فرم با موفقیت ارسال شد.
    </div>
<?php endif; ?>

<form method="post" class="reservation-form">
    <label>انتخاب تاریخ و ساعت:</label>
    <select name="slot_id" required>
        <option value="">انتخاب کنید...</option>
        <?php foreach($available_slots as $slot): ?>
            <option value="<?= $slot['id'] ?>">
                <?= $slot['date_jalali'] ?> - <?= $slot['time_slot'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>نوع مشاوره:</label>
    <div class="meeting-options">
        <label><input type="radio" name="meeting_type" value="حضوری" required> حضوری</label>
        <label><input type="radio" name="meeting_type" value="تلفنی" required> تلفنی</label>
    </div>

    <label for="name">نام کامل:</label>
    <input type="text" name="name" id="name" required>

    <label for="phone">شماره تماس:</label>
    <input type="text" name="phone" id="phone" required>

    <label for="notes">توضیحات:</label>
    <textarea name="notes" id="notes"></textarea>

    <button type="submit">ارسال درخواست</button>
</form>
</body>
</html>

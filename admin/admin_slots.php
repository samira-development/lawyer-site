<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('SECURE_ACCESS', true);
require_once __DIR__ . '/../php/db.php';
$pdo = getConnection();

$errors = [];
$success = false;

// =============================
// تابع تبدیل تاریخ جلالی به میلادی
// =============================
function jalaliToGregorian($jy, $jm, $jd) {
    $jy += 1595;
    $days = -355668 + (365 * $jy) + floor($jy / 33) * 8 + floor((($jy % 33) + 3) / 4) + (int)((($jm - 1) * 31) - (($jm / 7) * ($jm - 7))) + $jd;

    $gy = 400 * floor($days / 146097);
    $days %= 146097;
    if ($days > 36524) {
        $gy += 100 * floor(--$days / 36524);
        $days %= 36524;
        if ($days >= 365) $days++;
    }
    $gy += 4 * floor($days / 1461);
    $days %= 1461;
    if ($days > 365) {
        $gy += floor(($days - 1) / 365);
        $days = ($days - 1) % 365;
    }

    $gd = $days + 1;
    $months = [0,31,($gy%4==0&&($gy%100!=0||$gy%400==0)?29:28),31,30,31,30,31,31,30,31,30,31];
    for ($gm = 1; $gm <= 12; $gm++) {
        if ($gd <= $months[$gm]) break;
        $gd -= $months[$gm];
    }

    return [$gy, $gm, $gd];
}

// =============================
// افزودن اسلات جدید
// =============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_slot'])) {
    $date_jalali = htmlspecialchars(trim($_POST['date_jalali'] ?? ''));
    $time_slot = htmlspecialchars(trim($_POST['time_slot'] ?? ''));

    if (empty($date_jalali) || empty($time_slot)) {
        $errors[] = "همه فیلدها الزامی هستند.";
    } elseif (!preg_match('/^(\d{4})\/(\d{1,2})\/(\d{1,2})$/', $date_jalali, $matches)) {
        $errors[] = "فرمت تاریخ جلالی صحیح نیست (مثال: 1404/07/25).";
    } else {
        list(, $jy, $jm, $jd) = $matches;
        list($gy, $gm, $gd) = jalaliToGregorian((int)$jy, (int)$jm, (int)$jd);
        $date_gregorian = sprintf("%04d-%02d-%02d", $gy, $gm, $gd);

        try {
            $stmt = $pdo->prepare("INSERT INTO available_slots (date_gregorian, date_jalali, time_slot) VALUES (?, ?, ?)");
            $stmt->execute([$date_gregorian, $date_jalali, $time_slot]);
            $success = "✅ اسلات جدید با موفقیت اضافه شد.";
        } catch (PDOException $e) {
            $errors[] = "خطا در اضافه کردن اسلات: " . $e->getMessage();
        }
    }
}

// =============================
// حذف اسلات‌ها
// =============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_slots'])) {
    $ids = $_POST['slot_ids'] ?? [];
    if (!empty($ids)) {
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("DELETE FROM available_slots WHERE id IN ($placeholders) AND is_reserved = 0");
        $stmt->execute($ids);
        $success = "🗑 اسلات‌های انتخاب‌شده حذف شدند (رزرو شده‌ها حذف نمی‌شوند).";
    } else {
        $errors[] = "هیچ اسلاتی انتخاب نشده است.";
    }
}

// =============================
// دریافت همه اسلات‌ها
// =============================
$slots = $pdo->query("SELECT * FROM available_slots ORDER BY date_gregorian ASC, time_slot ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مدیریت اسلات‌ها</title>
    <link rel="stylesheet" href="../fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../css/kamaDatepicker.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="../css/reservation.css">
</head>
<body>
<h2>🗓 مدیریت اسلات‌های مشاوره</h2>

<?php if ($errors): ?>
    <div class="message error show">
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= $err ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php elseif ($success): ?>
    <div class="message success show"><?= $success ?></div>
<?php endif; ?>

<!-- فرم افزودن اسلات -->
<form method="post" class="reservation-form">
    <label>تاریخ (جلالی):</label>
    <input type="text" name="date_jalali" id="date_jalali" required placeholder="مثلاً 1404/07/25">

    <label>ساعت مشاوره:</label>
    <input type="text" name="time_slot" id="time_slot" required placeholder="مثلاً 10:30">

    <button type="submit" name="add_slot" class="btn btn-primary">➕ افزودن اسلات</button>
</form>

<!-- جدول اسلات‌ها -->
<form method="post">
    <table>
        <thead>
        <tr>
            <th>انتخاب</th>
            <th>تاریخ جلالی</th>
            <th>تاریخ میلادی</th>
            <th>ساعت</th>
            <th>رزرو شده</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($slots as $slot): ?>
            <tr>
                <td>
                    <?php if (!$slot['is_reserved']): ?>
                        <input type="checkbox" name="slot_ids[]" value="<?= $slot['id'] ?>">
                    <?php endif; ?>
                </td>
                <td><?= $slot['date_jalali'] ?></td>
                <td><?= $slot['date_gregorian'] ?></td>
                <td><?= $slot['time_slot'] ?></td>
                <td><?= $slot['is_reserved'] ? '✅' : '❌' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <button type="submit" name="delete_slots" class="btn btn-danger">🗑 حذف اسلات‌های انتخاب‌شده</button>
</form>

<!-- کتابخانه‌ها -->
<script src="../js/jquery.min.js"></script>
<script src="../js/kamaDatepicker.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // تاریخ جلالی
        kamaDatepicker('date_jalali', {
            buttonsColor: "purple",
            forceFarsiDigits: true,
            markHolidays: true,
            highlightSelectedDay: true
        });

        // ساعت
        flatpickr("#time_slot", {
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i",
            time_24hr: true,
            minuteIncrement: 15
        });
    });
</script>

<!-- جلوگیری از تداخل استایل‌ها -->
<style>
    body {
        font-family: "Vazirmatn", sans-serif;
        background: #f8fafc;
        padding: 20px;
        color: #222;
    }

    h2 {
        color: #5b21b6;
        margin-bottom: 20px;
    }

    input[type="text"] {
        padding: 8px 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
        width: 100%;
        margin-bottom: 10px;
        box-sizing: border-box;
    }

    input[type="text"]:focus {
        border-color: #6b21a8;
        box-shadow: 0 0 3px rgba(107, 33, 168, 0.4);
        outline: none;
    }

    button {
        padding: 10px 15px;
        border: none;
        border-radius: 8px;
        color: white;
        cursor: pointer;
        font-size: 15px;
    }

    .btn-primary { background-color: #6b21a8; }
    .btn-danger { background-color: #dc2626; }

    table {
        width: 100%;
        margin-top: 20px;
        border-collapse: collapse;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    table th, table td {
        border: 1px solid #e5e7eb;
        padding: 10px;
        text-align: center;
    }

    .message {
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .message.success { background: #d1fae5; color: #065f46; }
    .message.error { background: #fee2e2; color: #991b1b; }

    .kama-date-picker-container { z-index: 9999 !important; }
    .flatpickr-calendar { z-index: 10000 !important; }
</style>
</body>
</html>

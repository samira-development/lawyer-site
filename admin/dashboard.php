<?php
// نمایش خطا برای تست
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('SECURE_ACCESS', true);
require_once '../php/db.php';

// اتصال به دیتابیس
$pdo = getConnection();

// حذف چند رکورد یا همه رکوردها
$successMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_selected'], $_POST['selected']) && is_array($_POST['selected'])) {
        // حذف چند رکورد انتخاب شده
        $ids = array_map('intval', $_POST['selected']);
        $in  = str_repeat('?,', count($ids) - 1) . '?';
        $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id IN ($in)");
        $stmt->execute($ids);
        $successMessage = "✅ " . count($ids) . " پیام حذف شد.";
    } elseif (isset($_POST['delete_all'])) {
        // حذف همه رکوردها
        $stmt = $pdo->prepare("TRUNCATE TABLE contact_messages");
        $stmt->execute();
        $successMessage = "✅ همه پیام‌ها حذف شدند.";
    }
}

// واکشی پیام‌ها
$stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY id DESC");
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>پنل مدیریت پیام‌ها</title>
    <link rel="stylesheet" href="../css/reservation.css">

</head>
<body>
<h2>📨 مدیریت پیام‌های دریافتی</h2>

<?php if ($successMessage): ?>
    <div class="message success" style="display:block;">
        <?= $successMessage ?>
    </div>
<?php endif; ?>

<form method="post">
    <table>
        <thead>
        <tr>
            <th class="checkbox-col"><input type="checkbox" id="select_all"></th>
            <th>نام</th>
            <th>ایمیل</th>
            <th>شماره تماس</th>
            <th>موضوع</th>
            <th>پیام</th>
            <th>تاریخ ارسال</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($messages as $msg): ?>
            <tr>
                <td class="checkbox-col">
                    <input type="checkbox" name="selected[]" value="<?= $msg['id'] ?>">
                </td>
                <td><?= htmlspecialchars($msg['name']) ?></td>
                <td><?= htmlspecialchars($msg['email']) ?></td>
                <td><?= htmlspecialchars($msg['phone']) ?></td>
                <td><?= htmlspecialchars($msg['subject']) ?></td>
                <td><?= nl2br(htmlspecialchars($msg['message'])) ?></td>
                <td><?= date('Y-m-d H:i', strtotime($msg['created_at'])) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <button type="submit" name="delete_selected" class="btn">حذف انتخاب شده‌ها</button>
    <button type="submit" name="delete_all" class="btn" onclick="return confirm('آیا مطمئن هستید که همه پیام‌ها حذف شوند؟');">حذف همه</button>
</form>

<script>
    // انتخاب همه چک‌باکس‌ها
    const selectAll = document.getElementById('select_all');
    selectAll.addEventListener('change', function() {
        document.querySelectorAll('input[name="selected[]"]').forEach(cb => cb.checked = selectAll.checked);
    });
</script>

</body>
</html>

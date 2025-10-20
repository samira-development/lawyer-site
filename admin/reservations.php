<?php
// نمایش خطا برای تست
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('SECURE_ACCESS', true);
require_once '../php/db.php';

// اتصال به دیتابیس
$pdo = getConnection();

// حذف چند رزرو یا همه رزروها
$successMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_selected'], $_POST['selected']) && is_array($_POST['selected'])) {
        // حذف چند رزرو انتخاب شده
        $ids = array_map('intval', $_POST['selected']);
        $in  = str_repeat('?,', count($ids) - 1) . '?';
        $stmt = $pdo->prepare("DELETE FROM reservations WHERE id IN ($in)");
        $stmt->execute($ids);
        $successMessage = "✅ " . count($ids) . " رزرو حذف شد.";
    } elseif (isset($_POST['delete_all'])) {
        // حذف همه رزروها
        $stmt = $pdo->prepare("TRUNCATE TABLE reservations");
        $stmt->execute();
        $successMessage = "✅ همه رزروها حذف شدند.";
    }
}

// واکشی رزروها
$stmt = $pdo->query("SELECT * FROM reservations ORDER BY id DESC");
$reservations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>پنل مدیریت رزروها</title>
    <link rel="stylesheet" href="../css/reservation.css">
</head>
<body>
<h2>📅 مدیریت رزروها</h2>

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
            <th>نوع مشاوره</th>
            <th>نام</th>
            <th>شماره تماس</th>
            <th>تاریخ</th>
            <th>ساعت</th>
            <th>توضیحات</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($reservations as $res): ?>
            <tr>
                <td class="checkbox-col">
                    <input type="checkbox" name="selected[]" value="<?= $res['id'] ?>">
                </td>
                <td><?= htmlspecialchars($res['meeting_type']) ?></td>
                <td><?= htmlspecialchars($res['name']) ?></td>
                <td><?= htmlspecialchars($res['phone']) ?></td>
                <td><?= htmlspecialchars($res['meeting_date']) ?></td>
                <td><?= htmlspecialchars($res['meeting_time'] ?? '') ?></td>
                <td><?= nl2br(htmlspecialchars($res['notes'])) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <button type="submit" name="delete_selected" class="btn">حذف انتخاب شده‌ها</button>
    <button type="submit" name="delete_all" class="btn" onclick="return confirm('آیا مطمئن هستید که همه رزروها حذف شوند؟');">حذف همه</button>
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

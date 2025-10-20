<?php
const SECURE_ACCESS = true;
require_once '../php/db.php';

// اعتبارسنجی ورودی
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    header("Location: dashboard.php?error=invalid_id");
    exit;
}

$id = intval($_POST['id']);

// حذف پیام از دیتابیس
$stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
$stmt->execute([$id]);

// بازگشت به پنل با پیام موفقیت
header("Location: dashboard.php?deleted=1");
exit;


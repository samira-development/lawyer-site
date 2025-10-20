<?php
session_start();

require_once __DIR__ . '/vendor/autoload.php';  // مسیر به Composer
define('SECURE_ACCESS', true);
require_once __DIR__ . '/config/db.php';       // مسیر به فایل db.php

// بررسی اتصال PDO
if (!isset($pdo)) {
    die('❌ متغیر $pdo ساخته نشده است!');
}

// === تنظیمات Google Client ===
$client = new Google_Client();
$client->setClientId('YOUR_GOOGLE_CLIENT_ID');       // جایگزین با Client ID خودت
$client->setClientSecret('YOUR_GOOGLE_CLIENT_SECRET'); // جایگزین با Client Secret
$client->setRedirectUri('http://localhost/lawyer-site/google_callback.php'); // همان URI ثبت شده در Google
$client->addScope('email');
$client->addScope('profile');

// دریافت کد و گرفتن Access Token
if (!isset($_GET['code'])) {
    die('❌ کد دسترسی گوگل موجود نیست');
}

$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

// بررسی خطا در توکن
if (isset($token['error'])) {
    die('❌ خطا در دریافت توکن: ' . htmlspecialchars($token['error']));
}

$client->setAccessToken($token);

// گرفتن اطلاعات کاربر
$oauth = new Google_Service_Oauth2($client);
$userInfo = $oauth->userinfo->get();

$email     = $userInfo->email;
$name      = $userInfo->name;
$google_id = $userInfo->id;

// بررسی وجود کاربر در دیتابیس
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        // کاربر جدید، ثبت در دیتابیس
        $insert = $pdo->prepare("INSERT INTO users (name, email, google_id) VALUES (?, ?, ?)");
        $insert->execute([$name, $email, $google_id]);
    } else {
        // اگر google_id خالی بود، بروزرسانی کن
        if (!$user['google_id']) {
            $update = $pdo->prepare("UPDATE users SET google_id = ? WHERE email = ?");
            $update->execute([$google_id, $email]);
        }
    }
} catch (PDOException $e) {
    die('❌ خطا در دیتابیس: ' . $e->getMessage());
}

// ذخیره اطلاعات کاربر در سشن
$_SESSION['user'] = [
    'name'  => $name,
    'email' => $email,
    'id'    => $google_id
];

// هدایت به صفحه اصلی یا داشبورد
header('Location: index.php');
exit;

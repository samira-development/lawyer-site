<?php
/**
 * فایل اتصال به پایگاه داده (Database Connection)
 * نسخه حرفه‌ای و ماژولار برای استفاده در چندین صفحه
 * شامل مدیریت خطا و ذخیره در فایل لاگ
 */

if (!defined('SECURE_ACCESS')) {
    die('⛔ دسترسی غیرمجاز!');
}

/**
 * تابع اتصال به دیتابیس با PDO
 * @return PDO
 */
function getConnection(): PDO
{
    static $pdo = null; // جلوگیری از اتصال تکراری

    if ($pdo !== null) {
        return $pdo;
    }

    // تنظیمات دیتابیس
    $dbHost = "localhost";
    $dbName = "lawyer";   // نام دیتابیس خودت
    $dbUser = "root";     // نام کاربری دیتابیس
    $dbPass = "";         // رمز عبور (در XAMPP معمولاً خالیه)
    $charset = "utf8";

    try {
        $pdo = new PDO(
            "mysql:host=$dbHost;dbname=$dbName;charset=$charset",
            $dbUser,
            $dbPass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );

        return $pdo;

    } catch (PDOException $e) {

        // ایجاد پوشه log در صورت عدم وجود
        $logDir = __DIR__ . '/../log';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }

        // مسیر فایل لاگ
        $logFile = $logDir . '/error_log.txt';

        // ذخیره خطا در فایل لاگ
        $errorMessage = date('[Y-m-d H:i:s] ') . $e->getMessage() . PHP_EOL;
        file_put_contents($logFile, $errorMessage, FILE_APPEND);

        // نمایش پیام مناسب به کاربر
        if (in_array($_SERVER['SERVER_NAME'], ['localhost', '127.0.0.1'])) {
            // نمایش خطای کامل در حالت لوکال
            die("❌ خطا در اتصال به پایگاه داده: " . $e->getMessage());
        } else {
            // نمایش پیام عمومی در سایت آنلاین
            die("⚠️ خطای موقت در سرور. لطفاً بعداً دوباره تلاش کنید.");
        }
    }
}

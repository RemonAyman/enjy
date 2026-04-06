<?php
// إعدادات قاعدة البيانات (Database configuration)
$host = '127.0.0.1';
$dbname = 'cooking_db';
$user = 'root'; // افتراضي لـ XAMPP
$pass = '';     // افتراضي لـ XAMPP

try {
    // إنشاء اتصال (Create connection)
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass);
    // إعداد وضع الأخطاء (Set error mode to exception)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // جلب البيانات كـ Object افتراضياً
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
} catch (PDOException $e) {
    die("فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
}
?>

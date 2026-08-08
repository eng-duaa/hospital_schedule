<?php
$servername = "127.0.0.1:3307"; // تم استخدام IP المحلي مع تحديد البورت 3307 بدلاً من localhost
$username = "root";
$password = ""; // اتركها فارغة تماماً بدون مسافات
$dbname = "hospital_schedule_new"; // اسم قاعدة البيانات الجديدة

// إنشاء الاتصال مع تمرير السيرفر بالبورت الجديد
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// ضبط الترميز ليدعم اللغة العربية
mysqli_set_charset($conn, "utf8mb4");

// إدارة لغة الموقع عبر الـ Session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (isset($_GET['lang'])) {
    if ($_GET['lang'] == 'ar' || $_GET['lang'] == 'en') {
        $_SESSION['lang'] = $_GET['lang'];
    }
}
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en'; 
}
$lang = $_SESSION['lang'];
?>
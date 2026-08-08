<?php
include("db.php");
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// إدارة واختيار اللغة (عربي أو إنجليزي)
$lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar');
$_SESSION['lang'] = $lang;
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang == 'ar' ? 'نظام مواعيد المستشفى' : 'Hospital Schedule System'; ?></title>
    
    <!-- استدعاء ملف التنسيق الخارجي -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="lang-switch">
        <a href="?lang=ar">العربية</a> | <a href="?lang=en">English</a>
    </div>

    <h1>مستشفى شراف العام</h1>

    <div class="card">
        <div class="icon-box">
            <svg width="60" height="60" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="5" y="5" width="14" height="16" rx="2" fill="#9d8eb9"/>
                <path d="M9 2H15V5H9V2Z" fill="#75629c"/>
                <rect x="9" y="10" width="6" height="6" rx="1" fill="#ffffff"/>
                <rect x="11" y="9" width="2" height="8" rx="0.5" fill="#ffffff"/>
                <rect x="10" y="12" width="4" height="2" rx="0.5" fill="#ffffff"/>
                <circle cx="16" cy="17" r="1.5" fill="#ff7da7"/>
            </svg>
        </div>

        <h1>Hospital Schedule System</h1>
        <div class="subtitle">
            <?php echo $lang == 'ar' ? 'مرحباً بك في نظام إدارة مواعيد الأطباء' : 'Welcome to the Doctor Schedule Management System'; ?>
        </div>

        <div class="btn-container">
            <a href="schedule.php" class="btn">
                <span class="btn-icon">👥</span> <?php echo $lang == 'ar' ? 'عرض جدول الأطباء' : 'View Doctors Schedule'; ?>
            </a>
            
            <a href="login.php" class="btn">
                <span class="btn-icon">🔒</span> <?php echo $lang == 'ar' ? 'تسجيل دخول الإدارة' : 'Admin Login'; ?>
            </a>
        </div>
    </div>

    <div class="portal-footer">
        <p>&copy; 2026 نظام إدارة مواعيد الأطباء - كلية علوم وهندسة الحاسب - جامعة حائل</p>
    </div>

</body>
</html>
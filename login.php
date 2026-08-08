<?php
include("db.php");
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// إدارة واختيار اللغة (عربي أو إنجليزي)
$lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar');
$_SESSION['lang'] = $lang;

$error_msg = "";

// فحص هل المستخدم سجل دخوله مسبقاً أو الآن كـ أدمن
$is_admin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// معالجة إرسال نموذج تسجيل الدخول
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']); 

    // الاستعلام من جدول admin داخل قاعدة بياناتك الجديدة
    $query = "SELECT * FROM `admin` WHERE `Username`='$username' AND `Password`='$password'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        $is_admin = true; // تحويل الحالة فوراً لعرض الخدمات
    } else {
        $error_msg = $lang == 'ar' ? '⚠️ اسم المستخدم أو كلمة المرور غير صحيحة!' : '⚠️ Invalid username or password!';
    }
}

// معالجة تسجيل الخروج إذا تم الضغط عليه داخل نفس الصفحة
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    unset($_SESSION['admin_logged_in']);
    unset($_SESSION['admin_user']);
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
 <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang == 'ar' ? 'لوحة تحكم المسؤول' : 'Admin Area'; ?></title>
    <style>
        body {
            margin: 0; padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #cbeff4 0%, #a6e3e9 100%);
            background-image: linear-gradient(to bottom, rgba(203, 239, 244, 0.7), rgba(166, 227, 233, 0.85)),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="none" stroke="%23ffffff" stroke-width="3" stroke-opacity="0.6" d="M0,160 L500,160 L520,120 L540,200 L560,100 L580,220 L600,150 L620,170 L640,160 L1440,160"></path></svg>');
            background-repeat: no-repeat; background-position: center; background-size: cover;
            height: 100vh; display: flex; justify-content: center; align-items: center; position: relative;
        }
        
        /* شريط تبديل اللغة العلوي */
        .top-bar {
            position: absolute; top: 20px; <?php echo $lang == 'ar' ? 'left: 20px;' : 'right: 20px;'; ?>
            display: flex; gap: 10px; align-items: center;
        }
        .top-bar a { text-decoration: none; color: #1967d2; font-weight: bold; font-size: 14px; }

        /* البطاقة البيضاء المركزية المتناسقة مع صورتكِ */
        .card {
            background: #ffffff; border-radius: 16px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 40px; width: 90%; max-width: 500px; text-align: center;
        }
        .icon-box { margin-bottom: 15px; }
        h2 { color: #1967d2; font-size: 26px; margin: 0 0 15px 0; font-weight: 700; }
        .subtitle { color: #666666; font-size: 14px; margin: 0 0 25px 0; }

        /* تنسيق نموذج إدخال البيانات */
        .form-group { margin-bottom: 20px; text-align: <?php echo $lang == 'ar' ? 'right' : 'left'; ?>; }
        .form-group label { display: block; margin-bottom: 5px; color: #555; font-weight: 600; font-size: 14px; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; font-size: 14px; }
        
        .btn-primary {
            width: 100%; background-color: #1976d2; color: #ffffff; padding: 12px;
            font-size: 15px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer;
            box-shadow: 0 4px 12px rgba(25, 118, 210, 0.2); transition: all 0.2s;
        }
        .btn-primary:hover { background-color: #115293; }
        .error-msg { color: #d32f2f; font-size: 14px; margin-bottom: 15px; font-weight: 500; }

        /* تنسيق قائمة أزرار الخدمات المتناسقة */
        .services-list { list-style: none; padding: 0; margin: 0 0 25px 0; }
        .services-list li { margin-bottom: 12px; }
        .services-list a {
            display: block; background: #f5fafd; color: #1976d2; padding: 14px;
            border: 1px solid #e1f5fe; border-radius: 8px; text-decoration: none;
            font-weight: 600; transition: all 0.2s; font-size: 14px;
            text-align: <?php echo $lang == 'ar' ? 'right' : 'left'; ?>;
        }
        .services-list a:hover { background: #1976d2; color: #ffffff; }

        .logout-btn { color: #d32f2f; text-decoration: none; font-weight: bold; font-size: 14px; display: inline-block; margin-top: 10px; }
        .back-home { display: block; margin-top: 15px; color: #666; text-decoration: none; font-size: 13px; }
    </style>
</head>
<body>

    <div class="top-bar">
        <a href="?lang=ar">العربية</a> | <a href="?lang=en">English</a>
    </div>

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

        <?php if (!$is_admin): ?>
            <h2><?php echo $lang == 'ar' ? 'تسجيل دخول الإدارة' : 'Admin Login'; ?></h2>
            <div class="subtitle"><?php echo $lang == 'ar' ? 'الرجاء إدخال بيانات الاعتماد للوصول للخدمات' : 'Please enter your credentials to access services'; ?></div>

            <?php if($error_msg != ""): ?>
                <div class="error-msg"><?php echo $error_msg; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label><?php echo $lang == 'ar' ? 'اسم المستخدم' : 'Username'; ?></label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label><?php echo $lang == 'ar' ? 'كلمة المرور' : 'Password'; ?></label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" name="login" class="btn-primary"><?php echo $lang == 'ar' ? 'دخول' : 'Login'; ?></button>
            </form>
            
            <a href="index.php" class="back-home"><?php echo $lang == 'ar' ? '↩️ العودة للرئيسية' : '↩️ Back to Home'; ?></a>

        <?php else: ?>
            <h2><?php echo $lang == 'ar' ? 'لوحة تحكم الإدارة' : 'Admin Dashboard'; ?></h2>
            <div class="subtitle"><?php echo $lang == 'ar' ? 'مرحباً بك مجدداً! يمكنك الآن إدارة النظام بالكامل:' : 'Welcome back! You can now fully manage the system:'; ?></div>

            <ul class="services-list">
                <li><a href="add_doctor.php">📌 <?php echo $lang == 'ar' ? 'إضافة طبيب جديد' : 'Add New Doctor'; ?></a></li>
                <li><a href="manage_doctors.php">📋 <?php echo $lang == 'ar' ? 'عرض وإدارة الأطباء الحاليين' : 'Manage Doctors'; ?></a></li>
                <li><a href="add_schedule.php">⏳ <?php echo $lang == 'ar' ? 'إضافة مواعيد وجداول' : 'Add Schedule'; ?></a></li>
                <li><a href="manage_schedule.php">📆 <?php echo $lang == 'ar' ? 'عرض وإدارة المواعيد الحالية' : 'Manage Schedule'; ?></a></li>
            </ul>

            <a href="?action=logout" class="logout-btn">❌ <?php echo $lang == 'ar' ? 'تسجيل الخروج' : 'Logout'; ?></a>
        <?php endif; ?>
<?php
// 1. بدء الجلسة للتحقق من صلاحيات الأدمين
session_start();

// إذا لم يكن الأدمين مسجلاً دخوله، يتم منعه وتوجيهه لصفحة تسجيل الدخول
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// 2. تضمين ملف الاتصال بقاعدة البيانات
include("db.php");

// 3. التحقق من إرسال الـ ID الخاص بالجدول عبر الرابط (GET)
if (isset($_GET['id'])) {
    
    // تأمين الـ ID بتحويله إلى رقم صحيح (Integer) لمنع ثغرات SQL Injection
    $schedule_id = intval($_GET['id']); 

    // 4. كتابة استعلام الحذف الناعم (تحديث حالة الحذف إلى 1 بدلاً من مسح السجل نهائياً)
    $sql = "UPDATE Schedule SET is_deleted = 1 WHERE Schedule_ID = $schedule_id";

    // 5. تنفيذ الاستعلام
    if (mysqli_query($conn, $sql)) {
        // إذا نجح التحديث (الحذف الناعم)، يتم التوجيه لصفحة عرض الجداول مع رسالة نجاح
       header("Location: manage_schedule.php?success=1");
        exit();
    } else {
        // في حال حدوث خطأ أثناء التحديث
        echo "خطأ أثناء محاولة الحذف الناعم للموعد: " . mysqli_error($conn);
    }

} else {
    // إذا تم الدخول للملف مباشرة دون تمرير الـ id في الرابط
    echo "معرّف الموعد (Schedule_ID) غير موجود.";
}

// إغلاق الاتصال بقاعدة البيانات
mysqli_close($conn);
?>
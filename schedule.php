<?php
// 1. تضمين ملف الاتصال المفترض أنه يحتوي على الجلسة ومتغير الـ $lang
include("db.php");

// التحقق من أن متغير اللغة معرف، وإلا نضع الافتراضي 'en'
if (!isset($lang)) {
    $lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en';
}

// 2. تحديد أسماء الأعمدة ديناميكياً بناءً على اللغة المختارة
$dept_name_col = ($lang == 'ar') ? "Department_Name_AR" : "Department_Name_EN";
$doc_name_col  = ($lang == 'ar') ? "Name_AR" : "Name_EN";
$day_col       = ($lang == 'ar') ? "Day_AR" : "Day_EN";
$status_col    = ($lang == 'ar') ? "Status_AR" : "Status_EN";

// جلب الأقسام لتعبئة القائمة المنسدلة (Dropdown)
$dept_query = "SELECT Department_ID, $dept_name_col AS dept_name FROM Department";
$dept_result = mysqli_query($conn, $dept_query);
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo ($lang == 'ar') ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo ($lang == 'ar') ? "جدول المواعيد" : "Hospital Schedule"; ?></title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        /* تنسيق بسيط ومطابق لشكل الواجهة الفتحة في جهازك */
        body { font-family: Arial, sans-serif; background-color: #f0fdfa; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; }
        select, button { padding: 10px; font-size: 16px; margin: 10px; border-radius: 6px; border: 1px solid #ccc; }
        button { background-color: #1d70b8; color: white; cursor: pointer; border: none; padding: 10px 25px; }
        button:hover { background-color: #005a9c; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background-color: #1d70b8; color: white; }
        .lang-switch { text-align: <?php echo ($lang == 'ar') ? 'left' : 'right'; ?>; margin-bottom: 20px; }
        .lang-switch a { text-decoration: none; font-weight: bold; color: #1d70b8; margin: 0 10px; }
    </style>
</head>
<body>

<div class="container">
    <div class="lang-switch">
        <a href="?lang=ar">العربية</a> | <a href="?lang=en">English</a>
    </div>

    <h2><?php echo ($lang == 'ar') ? "اختر القسم" : "Select Department"; ?></h2>
    
    <form method="GET" action="schedule.php">
        <input type="hidden" name="lang" value="<?php echo $lang; ?>">
        
        <select name="department_id" required>
            <option value=""><?php echo ($lang == 'ar') ? "-- اختر من القائمة --" : "-- Select --"; ?></option>
            <?php 
            if ($dept_result && mysqli_num_rows($dept_result) > 0) {
                while($dept = mysqli_fetch_assoc($dept_result)) {
                    // جعل القسم المحدد سابقاً يبقى مختاراً داخل القائمة المنسدلة
                    $selected = (isset($_GET['department_id']) && $_GET['department_id'] == $dept['Department_ID']) ? "selected" : "";
                    echo "<option value='".$dept['Department_ID']."' $selected>".$dept['dept_name']."</option>";
                }
            }
            ?>
        </select>
        <br>
        <button type="submit"><?php echo ($lang == 'ar') ? "عرض الجدول" : "View Schedule"; ?></button>
    </form>

    <hr style="margin: 30px 0; border: 0; border-top: 1px solid #eee;">

    <?php
    // إذا قام المريض باختيار قسم معين، نقوم بجلب المواعيد الخاصة به
    if (isset($_GET['department_id']) && !empty($_GET['department_id'])) {
        $selected_dept = intval($_GET['department_id']);
        
        // استعلام جلب المواعيد مع ربط جدول الأطباء وتحديد الحقول بناءً على اللغة المفعلة (السطر 97 المصلح)
        $schedule_query = "SELECT 
                                Doctor.$doc_name_col AS doc_name, 
                                Schedule.$day_col AS schedule_day, 
                                Schedule.Start_Time, 
                                Schedule.End_Time, 
                                Schedule.$status_col AS schedule_status 
                           FROM Schedule 
                           JOIN Doctor ON Schedule.Doctor_ID = Doctor.Doctor_ID 
                           WHERE Doctor.Department_ID = $selected_dept";
                           
        $schedule_result = mysqli_query($conn, $schedule_query);

        if ($schedule_result && mysqli_num_rows($schedule_result) > 0) {
            echo "<table>";
            if ($lang == 'ar') {
                echo "<tr><th>الطبيب</th><th>اليوم</th><th>وقت البدء</th><th>وقت الانتهاء</th><th>الحالة</th></tr>";
            } else {
                echo "<tr><th>Doctor</th><th>Day</th><th>Start Time</th><th>End Time</th><th>Status</th></tr>";
            }

            while ($row = mysqli_fetch_assoc($schedule_result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['doc_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['schedule_day']) . "</td>";
                echo "<td>" . htmlspecialchars($row['Start_Time']) . "</td>";
                echo "<td>" . htmlspecialchars($row['End_Time']) . "</td>";
                echo "<td>" . htmlspecialchars($row['schedule_status']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color: red; margin-top: 20px;'>";
            echo ($lang == 'ar') ? "لا توجد مواعيد متاحة لهذا القسم حالياً." : "No schedules available for this department.";
            echo "</p>";
        }
    }
    ?>
</div>

</body>
</html>
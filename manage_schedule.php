<?php
include("db.php");

// حماية الصفحة
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_logged_in']) && !isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit(); 
}

// جلب اللغة الحالية المحددة في النظام (الافتراضية عربي إذا لم تكن محددة)
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';

$doc_name = ($lang == 'ar') ? "Doctor.Name_AR" : "Doctor.Name_EN";
$day_name = ($lang == 'ar') ? "Schedule.Day_AR" : "Schedule.Day_EN";
$status_name = ($lang == 'ar') ? "Schedule.Status_AR" : "Schedule.Status_EN";

// 🛠️ التعديل هنا: تصفية المواعيد غير المحذوفة ناعماً، وتصفية مواعيد الأطباء الفعالين فقط
$sql = "SELECT Schedule.Schedule_ID, $doc_name AS doctor_name, $day_name AS schedule_day, 
               Schedule.Start_Time, Schedule.End_Time, $status_name AS schedule_status 
        FROM Schedule
        JOIN Doctor ON Schedule.Doctor_ID = Doctor.Doctor_ID
        WHERE Schedule.is_deleted = 0 AND Doctor.is_deleted = 0";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("خطأ في جلب المواعيد: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo $lang == 'ar' ? 'إدارة المواعيد' : 'Manage Schedule'; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2><?php echo $lang == 'ar' ? 'إدارة مواعيد المستشفى' : 'Manage Hospital Schedule'; ?></h2>
        <a href="index.php" class="back-link"><- <?php echo $lang == 'ar' ? 'العودة للرئيسية' : 'Back to Dashboard'; ?></a>
        <br><br>
        
        <table border="1" cellpadding="8">
            <tr>
                <th>ID</th>
                <th><?php echo $lang == 'ar' ? 'الطبيب' : 'Doctor'; ?></th>
                <th><?php echo $lang == 'ar' ? 'اليوم' : 'Day'; ?></th>
                <th><?php echo $lang == 'ar' ? 'وقت البدء' : 'Start Time'; ?></th>
                <th><?php echo $lang == 'ar' ? 'وقت الانتهاء' : 'End Time'; ?></th>
                <th><?php echo $lang == 'ar' ? 'الحالة' : 'Status'; ?></th>
                <th><?php echo $lang == 'ar' ? 'العمليات' : 'Actions'; ?></th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><b><?php echo $row['Schedule_ID']; ?></b></td>
                <td><?php echo $row['doctor_name']; ?></td>
                <td><?php echo $row['schedule_day']; ?></td>
                <td><?php echo $row['Start_Time']; ?></td>
                <td><?php echo $row['End_Time']; ?></td>
                <td><?php echo $row['schedule_status']; ?></td>
                <td>
                    <a href="edit_schedule.php?id=<?php echo $row['Schedule_ID']; ?>" class="btn-action btn-edit">
                        <?php echo $lang == 'ar' ? 'تعديل' : 'Edit'; ?>
                    </a> | 
                    <a href="delete_schedule.php?id=<?php echo $row['Schedule_ID']; ?>" class="btn-action btn-delete" onclick="return confirm('<?php echo $lang == 'ar' ? 'هل أنت متأكد من حذف هذا الموعد؟' : 'Are you sure you want to delete this schedule?'; ?>')">
                        <?php echo $lang == 'ar' ? 'حذف' : 'Delete'; ?>
                    </a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
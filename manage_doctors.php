<?php
include("db.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// جلب اللغة الحالية المحددة في النظام (الافتراضية عربي إذا لم تكن محددة)
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';

// اختيار الأعمدة المناسبة بناءً على لغة النظام لمنع الأخطاء
if ($lang == 'ar') {
    $name_column = "doctor.Name_AR AS Doctor_Name";
    // إذا كان اسم الحقل في جدول الأقسام هو Department_Name_AR
    $dept_column = "department.Department_Name_AR AS Dept_Name"; 
} else {
    $name_column = "doctor.Name_EN AS Doctor_Name";
    // إذا كان اسم الحقل في جدول الأقسام هو Department_Name_EN
    $dept_column = "department.Department_Name_EN AS Dept_Name"; 
}

// 🛠️ التعديل هنا: إضافة شرط تصفية الحذف الناعم (WHERE doctor.is_deleted = 0)
$query = "SELECT 
            doctor.Doctor_ID, 
            $name_column, 
            $dept_column 
          FROM doctor 
          LEFT JOIN department ON doctor.Department_ID = department.Department_ID
          WHERE doctor.is_deleted = 0";

$result = mysqli_query($conn, $query);

// محاولة احتياطية: إذا لم يجد الأعمدة المترجمة في جدول الأقسام، يجرب الحقل العادي منعاً للانهيار
if (!$result) {
    // 🛠️ التعديل هنا أيضاً للحالة الاحتياطية
    $query = "SELECT 
                doctor.Doctor_ID, 
                $name_column, 
                department.Department_Name AS Dept_Name 
              FROM doctor 
              LEFT JOIN department ON doctor.Department_ID = department.Department_ID
              WHERE doctor.is_deleted = 0";
    $result = mysqli_query($conn, $query);
}

if (!$result) {
    die("خطأ في الاستعلام: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
 <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang == 'ar' ? 'إدارة الأطباء' : 'Manage Doctors'; ?></title>
    <style>
        body {
            margin: 0; padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #cbeff4 0%, #a6e3e9 100%);
            min-height: 100vh;
            display: flex; flex-direction: column; align-items: center;
        }
        .container {
            background: #ffffff; border-radius: 16px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 30px; width: 95%; max-width: 900px; margin-top: 40px;
        }
        h2 { color: #1976d2; margin-bottom: 20px; text-align: center; font-size: 26px; }
        
        table {
            width: 100%; border-collapse: collapse; margin-top: 15px; background: #fff;
            border-radius: 8px; overflow: hidden;
        }
        th, td { padding: 12px 15px; text-align: <?php echo $lang == 'ar' ? 'right' : 'left'; ?>; }
        th { background-color: #1976d2; color: white; font-weight: 600; }
        tr { border-bottom: 1px solid #e1f5fe; }
        tr:hover { background-color: #f5fafd; }
        
        .btn-action {
            padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold; display: inline-block;
        }
        .btn-edit { background-color: #4caf50; color: white; }
        .btn-edit:hover { background-color: #388e3c; }
        .btn-delete { background-color: #f44336; color: white; margin: 0 5px; }
        .btn-delete:hover { background-color: #d32f2f; }
        
        .back-link { display: inline-block; margin-bottom: 15px; color: #1967d2; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <div class="container">
        <a href="login.php" class="back-link">
            <?php echo $lang == 'ar' ? '↩️ العودة للوحة التحكم' : '↩️ Back to Dashboard'; ?>
        </a>

        <h2><?php echo $lang == 'ar' ? 'إدارة الأطباء الحاليين' : 'Manage Current Doctors'; ?></h2>

        <table>
            <tr>
                <th><?php echo $lang == 'ar' ? 'الرقم المعرف' : 'ID'; ?></th>
                <th><?php echo $lang == 'ar' ? 'اسم الطبيب' : 'Doctor Name'; ?></th>
                <th><?php echo $lang == 'ar' ? 'القسم' : 'Department'; ?></th>
                <th><?php echo $lang == 'ar' ? 'تعديل' : 'Edit'; ?></th>
                <th><?php echo $lang == 'ar' ? 'حذف' : 'Delete'; ?></th>
            </tr>

            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><b><?php echo $row['Doctor_ID']; ?></b></td>
                <td><?php echo $row['Doctor_Name']; ?></td>
                <td><?php echo $row['Dept_Name'] ? $row['Dept_Name'] : ($lang == 'ar' ? 'غير محدد' : 'Not Assigned'); ?></td>
                <td>
                    <a href="edit_doctor.php?id=<?php echo $row['Doctor_ID']; ?>" class="btn-action btn-edit">
                        <?php echo $lang == 'ar' ? 'تعديل' : 'Edit'; ?>
                    </a>
                </td>
                <td>
                    <a href="delete_doctor.php?id=<?php echo $row['Doctor_ID']; ?>" class="btn-action btn-delete" onclick="return confirm('<?php echo $lang == 'ar' ? 'هل أنت متأكد من الحذف؟' : 'Are you sure you want to delete?'; ?>')">
                        <?php echo $lang == 'ar' ? 'حذف' : 'Delete'; ?>
                    </a>
                </td>
            </tr>
            <?php
                }
            } else {
            ?>
            <tr>
                <td colspan="5" style="text-align: center; color: #666;">
                    <?php echo $lang == 'ar' ? 'لا يوجد أطباء مضافين حالياً.' : 'No doctors found.'; ?>
                </td>
            </tr>
            <?php
            }
            ?>
        </table>
    </div>

</body>
</html>
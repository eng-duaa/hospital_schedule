<?php
include("db.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// جلب اللغة الحالية المحددة في النظام (الافتراضية عربي)
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';

$success_msg = "";
$error_msg = "";

// التأكد من إرسال المعرف (ID) الخاص بالطبيب في الرابط
if (isset($_GET['id'])) {
    $doctor_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // جلب بيانات الطبيب الحالية
    $query = "SELECT * FROM doctor WHERE Doctor_ID = '$doctor_id'";
    $result = mysqli_query($conn, $query);
    $doctor = mysqli_fetch_assoc($result);
    
    if (!$doctor) {
        die($lang == 'ar' ? "الطبيب غير موجود!" : "Doctor not found!");
    }
} else {
    header("Location: manage_doctors.php");
    exit();
}

// جلب الأقسام لقائمة الاختيار المنسدلة
$dept_query = "SELECT * FROM department";
$dept_result = mysqli_query($conn, $dept_query);

// معالجة تحديث البيانات عند الضغط على زر الحفظ
if (isset($_POST['update_doctor'])) {
    $name_ar = mysqli_real_escape_string($conn, trim($_POST['name_ar']));
    $name_en = mysqli_real_escape_string($conn, trim($_POST['name_en']));
    $department_id = mysqli_real_escape_string($conn, $_POST['department_id']);
    
    // استعلام التحديث للحقول الجديدة
    $update_query = "UPDATE doctor SET 
                        Name_AR = '$name_ar', 
                        Name_EN = '$name_en', 
                        Department_ID = '$department_id' 
                     WHERE Doctor_ID = '$doctor_id'";
                     
    if (mysqli_query($conn, $update_query)) {
        $success_msg = $lang == 'ar' ? '✅ تم تحديث بيانات الطبيب بنجاح!' : '✅ Doctor details updated successfully!';
        // إعادة جلب البيانات المحدثة لتعرض في الخانات
        $query = "SELECT * FROM doctor WHERE Doctor_ID = '$doctor_id'";
        $result = mysqli_query($conn, $query);
        $doctor = mysqli_fetch_assoc($result);
    } else {
        $error_msg = $lang == 'ar' ? '❌ خطأ أثناء التحديث: ' . mysqli_error($conn) : '❌ Update error: ' . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
 <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang == 'ar' ? 'تعديل بيانات الطبيب' : 'Edit Doctor'; ?></title>
    <style>
        body {
            margin: 0; padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #cbeff4 0%, #a6e3e9 100%);
            background-image: linear-gradient(to bottom, rgba(203, 239, 244, 0.7), rgba(166, 227, 233, 0.85)),
                url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="none" stroke="%23ffffff" stroke-width="3" stroke-opacity="0.6" d="M0,160 L500,160 L520,120 L540,200 L560,100 L580,220 L600,150 L620,170 L640,160 L1440,160"></path></svg>');
            background-repeat: no-repeat; background-position: center; background-size: cover;
            min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; box-sizing: border-box;
        }
        .card {
            background: #ffffff; border-radius: 16px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            padding: 40px; width: 100%; max-width: 550px; box-sizing: border-box;
        }
        h2 { color: #1976d2; text-align: center; margin-top: 0; margin-bottom: 25px; font-weight: 700; }
        .form-group { margin-bottom: 20px; text-align: <?php echo $lang == 'ar' ? 'right' : 'left'; ?>; }
        .form-group label { display: block; margin-bottom: 8px; color: #444; font-weight: 600; font-size: 14px; }
        .form-group input, .form-group select {
            width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; font-size: 14px; background: #fff;
            height: 45px; display: block;
        }
        .btn-submit {
            width: 100%; background-color: #1976d2; color: #ffffff; padding: 14px;
            font-size: 16px; font-weight: 600; border: none; border-radius: 8px; cursor: pointer;
            box-shadow: 0 4px 12px rgba(25, 118, 210, 0.2); transition: all 0.2s; margin-top: 10px;
        }
        .btn-submit:hover { background-color: #115293; }
        .msg { padding: 12px; border-radius: 6px; margin-bottom: 20px; text-align: center; font-weight: 600; font-size: 14px; }
        .success { background: #e8f5e9; color: #2e7d32; }
        .error { background: #ffebee; color: #c62828; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #1967d2; text-decoration: none; font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>

    <div class="card">
        <a href="manage_doctors.php" class="back-link">
            <?php echo $lang == 'ar' ? '↩️ العودة لإدارة الأطباء' : '↩️ Back to Manage Doctors'; ?>
        </a>

        <h2><?php echo $lang == 'ar' ? 'تعديل بيانات الطبيب' : 'Edit Doctor Details'; ?></h2>

        <?php if($success_msg != ""): ?> <div class="msg success"><?php echo $success_msg; ?></div> <?php endif; ?>
        <?php if($error_msg != ""): ?> <div class="msg error"><?php echo $error_msg; ?></div> <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label><?php echo $lang == 'ar' ? 'اسم الطبيب (بالعربية)' : 'Doctor Name (Arabic)'; ?></label>
                <input type="text" name="name_ar" value="<?php echo htmlspecialchars($doctor['Name_AR']); ?>" required>
            </div>

            <div class="form-group">
                <label><?php echo $lang == 'ar' ? 'اسم الطبيب (بالإنجليزية)' : 'Doctor Name (English)'; ?></label>
                <input type="text" name="name_en" value="<?php echo htmlspecialchars($doctor['Name_EN']); ?>" required>
            </div>

            <div class="form-group">
                <label><?php echo $lang == 'ar' ? 'القسم' : 'Department'; ?></label>
                <select name="department_id" required>
                    <option value=""><?php echo $lang == 'ar' ? '-- اختر القسم --' : '-- Select Department --'; ?></option>
                    <?php
                    if ($dept_result && mysqli_num_rows($dept_result) > 0) {
                        while($dept = mysqli_fetch_assoc($dept_result)) {
                            
                            // اختيار اسم الحقل المتوفر في قاعدة البيانات بشكل مرن
                            if (isset($dept['Department_Name_AR']) && $lang == 'ar') {
                                $dept_name = $dept['Department_Name_AR'];
                            } elseif (isset($dept['Department_Name_EN']) && $lang == 'en') {
                                $dept_name = $dept['Department_Name_EN'];
                            } elseif (isset($dept['Department_Name'])) {
                                $dept_name = $dept['Department_Name'];
                            } else {
                                $dept_name = reset($dept); // حل احتياطي لأي اسم حقل آخر
                            }

                            $selected = ($dept['Department_ID'] == $doctor['Department_ID']) ? "selected" : "";
                            
                            echo '<option value="' . htmlspecialchars($dept['Department_ID']) . '" ' . $selected . '>' . htmlspecialchars($dept_name) . '</option>';
                        }
                    }
                    ?>
                </select>
            </div>

            <button type="submit" name="update_doctor" class="btn-submit">
                <?php echo $lang == 'ar' ? 'حفظ التعديلات' : 'Save Changes'; ?>
            </button>
        </form>
    </div>

</body>
</html>
<?php
// استدعاء ملف الاتصال أولاً قبل أي عملية
include("db.php");

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// جلب اللغة الحالية المحددة في النظام (الافتراضية عربي)
$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'ar';
$doctor_name_col = ($lang == 'ar') ? 'Name_AR' : 'Name_EN';

// جلب قائمة الأطباء بشكل سليم ومتوافق مع اللغات
$doctor_query = "SELECT Doctor_ID, $doctor_name_col AS Doctor_Name FROM doctor";
$doctor_result = mysqli_query($conn, $doctor_query);

$success_msg = "";
$error_msg = "";

// معالجة إرسال النموذج وحفظ الجدول في قاعدة البيانات
if (isset($_POST['save_schedule'])) {
    $doctor_id = mysqli_real_escape_string($conn, $_POST['doctor_id']);
    $day = mysqli_real_escape_string($conn, $_POST['day']);
    $start_time = mysqli_real_escape_string($conn, $_POST['start_time']);
    $end_time = mysqli_real_escape_string($conn, $_POST['end_time']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    // استعلام الإدخال (تأكدي من مطابقة أسماء الحقول لجدول المواعيد لديكِ)
    $insert_query = "INSERT INTO schedule (Doctor_ID, Day, Start_Time, End_Time, Status) 
                     VALUES ('$doctor_id', '$day', '$start_time', '$end_time', '$status')";
    
    if (mysqli_query($conn, $insert_query)) {
        $success_msg = $lang == 'ar' ? '✅ تم حفظ الموعد بنجاح!' : '✅ Schedule saved successfully!';
    } else {
        $error_msg = $lang == 'ar' ? '❌ خطأ أثناء الحفظ: ' . mysqli_error($conn) : '❌ Error saving: ' . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
 <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang == 'ar' ? 'إضافة جدول مواعيد' : 'Add Schedule'; ?></title>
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
            padding: 40px; width: 100%; max-width: 600px; box-sizing: border-box;
        }
        h2 { color: #1976d2; text-align: center; margin-top: 0; margin-bottom: 25px; font-weight: 700; }
        .form-group { margin-bottom: 20px; text-align: <?php echo $lang == 'ar' ? 'right' : 'left'; ?>; }
        .form-group label { display: block; margin-bottom: 8px; color: #444; font-weight: 600; font-size: 14px; }
        .form-group select, .form-group input {
            width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; font-size: 14px; background: #fff;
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
        <a href="login.php" class="back-link">
            <?php echo $lang == 'ar' ? '↩️ العودة للوحة التحكم' : '↩️ Back to Dashboard'; ?>
        </a>

        <h2><?php echo $lang == 'ar' ? 'إضافة جدول مواعيد جديد' : 'Add New Schedule'; ?></h2>

        <?php if($success_msg != ""): ?> <div class="msg success"><?php echo $success_msg; ?></div> <?php endif; ?>
        <?php if($error_msg != ""): ?> <div class="msg error"><?php echo $error_msg; ?></div> <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label><?php echo $lang == 'ar' ? 'الطبيب' : 'Doctor'; ?></label>
                <select name="doctor_id" required>
                    <option value=""><?php echo $lang == 'ar' ? '-- اختر الطبيب --' : '-- Select Doctor --'; ?></option>
                    <?php
                    if ($doctor_result && mysqli_num_rows($doctor_result) > 0) {
                        while($doc = mysqli_fetch_assoc($doctor_result)) {
                            echo "<option value='" . $doc['Doctor_ID'] . "'>" . $doc['Doctor_Name'] . "</option>";
                        }
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label><?php echo $lang == 'ar' ? 'اليوم' : 'Day'; ?></label>
                <select name="day" required>
                    <option value="Sunday"><?php echo $lang == 'ar' ? 'الأحد' : 'Sunday'; ?></option>
                    <option value="Monday"><?php echo $lang == 'ar' ? 'الإثنين' : 'Monday'; ?></option>
                    <option value="Tuesday"><?php echo $lang == 'ar' ? 'الثلاثاء' : 'Tuesday'; ?></option>
                    <option value="Wednesday"><?php echo $lang == 'ar' ? 'الأربعاء' : 'Wednesday'; ?></option>
                    <option value="Thursday"><?php echo $lang == 'ar' ? 'الخميس' : 'Thursday'; ?></option>
                    <option value="Friday"><?php echo $lang == 'ar' ? 'الجمعة' : 'Friday'; ?></option>
                    <option value="Saturday"><?php echo $lang == 'ar' ? 'السبت' : 'Saturday'; ?></option>
                </select>
            </div>

            <div class="form-group">
                <label><?php echo $lang == 'ar' ? 'وقت البدء' : 'Start Time'; ?></label>
                <input type="time" name="start_time" required>
            </div>

            <div class="form-group">
                <label><?php echo $lang == 'ar' ? 'وقت الانتهاء' : 'End Time'; ?></label>
                <input type="time" name="end_time" required>
            </div>

            <div class="form-group">
                <label><?php echo $lang == 'ar' ? 'الحالة' : 'Status'; ?></label>
                <select name="status" required>
                    <option value="Available"><?php echo $lang == 'ar' ? 'متاح' : 'Available'; ?></option>
                    <option value="Not Available"><?php echo $lang == 'ar' ? 'غير متاح' : 'Not Available'; ?></option>
                </select>
            </div>

            <button type="submit" name="save_schedule" class="btn-submit">
                <?php echo $lang == 'ar' ? 'حفظ الموعد' : 'Save Schedule'; ?>
            </button>
        </form>
    </div>

</body>
</html>
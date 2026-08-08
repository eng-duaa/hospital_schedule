<?php
include("db.php");

if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit(); }

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM Schedule WHERE Schedule_ID = $id");
    $row = mysqli_fetch_assoc($result);
}

if(isset($_POST['update_schedule'])) {
    $id = $_POST['id'];
    $day_en = mysqli_real_escape_string($conn, $_POST['day_en']);
    $day_ar = mysqli_real_escape_string($conn, $_POST['day_ar']);
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $status_en = mysqli_real_escape_string($conn, $_POST['status_en']);
    $status_ar = mysqli_real_escape_string($conn, $_POST['status_ar']);

    $sql = "UPDATE Schedule SET 
            Day_EN='$day_en', Day_AR='$day_ar', 
            Start_Time='$start_time', End_Time='$end_time', 
            Status_EN='$status_en', Status_AR='$status_ar' 
            WHERE Schedule_ID=$id";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: manage_schedule.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Schedule</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Edit Schedule / تعديل الموعد</h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $row['Schedule_ID']; ?>">
        Day (English): <input type="text" name="day_en" value="<?php echo $row['Day_EN']; ?>" required><br><br>
        اليوم (بالعربي): <input type="text" name="day_ar" value="<?php echo $row['Day_AR']; ?>" required><br><br>
        Start Time: <input type="time" name="start_time" value="<?php echo $row['Start_Time']; ?>" required><br><br>
        End Time: <input type="time" name="end_time" value="<?php echo $row['End_Time']; ?>" required><br><br>
        Status (English): <input type="text" name="status_en" value="<?php echo $row['Status_EN']; ?>" required><br><br>
        الحالة (بالعربي): <input type="text" name="status_ar" value="<?php echo $row['Status_AR']; ?>" required><br><br>
        <button type="submit" name="update_schedule">Update / تحديث</button>
    </form>
</body>
</html>
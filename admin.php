<?php

session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="logo">
🏥
</div>

<h1>Hospital Schedule System</h1>

<div class="menu">

<a href="add_doctor.php">👨‍⚕️ Add Doctor</a>

<a href="manage_doctors.php">📋 Manage Doctors</a>

<a href="add_schedule.php">📅 Add Schedule</a>

<a href="manage_schedule.php">🗂 Manage Schedule</a>

<a href="schedule.php">👀 View Schedule</a>

<a href="logout.php">🚪 Logout</a>

</div>

</body>

</html>
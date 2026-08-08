<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
session_unset();
session_destroy();
header("Location: schedule.php"); // العودة لصفحة العرض العامة للمرضى
exit();
?>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<h2>مرحبًا بك! لقد سجلت الدخول بنجاح ✅</h2>
<a href="logout.php">تسجيل الخروج</a>

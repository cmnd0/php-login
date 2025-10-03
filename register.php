<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $password]);
        echo "✅ تم التسجيل بنجاح! <a href='login.php'>تسجيل الدخول</a>";
    } catch (PDOException $e) {
        echo "❌ خطأ: " . $e->getMessage();
    }
}
?>

<form method="POST">
    <h2>تسجيل حساب جديد</h2>
    اسم المستخدم: <input type="text" name="username" required><br>
    البريد الإلكتروني: <input type="email" name="email" required><br>
    كلمة المرور: <input type="password" name="password" required><br>
    <button type="submit">تسجيل</button>
</form>

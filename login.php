<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: welcome.php");
        exit;
    } else {
        echo "❌ اسم المستخدم أو كلمة المرور غير صحيحة.";
    }
}
?>

<form method="POST">
    <h2>تسجيل الدخول</h2>
    اسم المستخدم: <input type="text" name="username" required><br>
    كلمة المرور: <input type="password" name="password" required><br>
    <button type="submit">دخول</button>
</form>

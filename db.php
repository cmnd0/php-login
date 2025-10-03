<?php
$host = "dpg-d3g15r1r0fns73dm3kug-a.oregon-postgres.render.com";
$dbname = "gestion_e65f";
$user = "postgresql";
$password = "mmcGYny2kIUUZIC2VEV5VuekkibKGiBY";

try {
    $pdo = new PDO("pgsql:host=$host;port=5432;dbname=$dbname;sslmode=require", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ فشل الاتصال: " . $e->getMessage());
}
?>

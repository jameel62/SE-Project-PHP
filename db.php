<?php
// إعدادات الاتصال
$host = "localhost";
$user = "root";
$pass = "";
$db   = "project_db";

// إنشاء الاتصال
$conn = mysqli_connect($host, $user, $pass, $db);

// التحقق من الاتصال
if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}
?>
<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل حساب جديد</title>
</head>
<body>
    <h2>تسجيل الدخول</h2>
    <form method="POST" action="">
        <label>اسم المستخدم:</label><br>
        <input type="text" name="username" required><br><br>
        
        <label>كلمة المرور:</label><br>
        <input type="password" name="password" required><br><br>
        
        <button type="submit" name="register">تسجيل الحساب</button>
    </form>

    <?php
    if (isset($_POST['register'])) {
        $user = mysqli_real_escape_with_string($conn, $_POST['username']);
        $pass = $_POST['password']; // في المشاريع المتقدمة نستخدم password_hash

        $sql = "INSERT INTO users (username, password) VALUES ('$user', '$pass')";
        
        if (mysqli_query($conn, $sql)) {
            echo "<p style='color:green;'>تم التسجيل بنجاح! <a href='login.php'>سجل دخولك من هنا</a></p>";
        } else {
            echo "<p style='color:red;'>خطأ: اسم المستخدم موجود مسبقاً!</p>";
        }
    }
    ?>
</body>
</html>
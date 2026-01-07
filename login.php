<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
</head>
<body>
    <h2>تسجيل الدخول للنظام</h2>
    <form method="POST" action="">
        <label>اسم المستخدم:</label><br>
        <input type="text" name="username" required><br><br>
        
        <label>كلمة المرور:</label><br>
        <input type="password" name="password" required><br><br>
        
        <button type="submit" name="login">دخول</button>
    </form>

    <?php
    if (isset($_POST['login'])) {
        $user = mysqli_real_escape_string($conn, $_POST['username']);
        $pass = $_POST['password'];

        $sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            echo "<h3 style='color:blue;'>مرحباً بك $user، تم تسجيل الدخول بنجاح!</h3>";
        } else {
            echo "<p style='color:red;'>اسم المستخدم أو كلمة المرور غير صحيحة!</p>";
        }
    }
    ?>
</body>
</html>
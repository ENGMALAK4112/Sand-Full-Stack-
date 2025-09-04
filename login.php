<?php
session_start();
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // التحقق من بيانات تسجيل الدخول
    $sql = "SELECT * FROM Users WHERE Email='$email' AND Passwords='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // تسجيل الدخول بنجاح
        $_SESSION['loggedin'] = true;
        $_SESSION['email'] = $email;
        header('Location: index.php'); // إعادة توجيه إلى الصفحة الرئيسية بعد تسجيل الدخول
    } else {
        echo "البريد الإلكتروني أو كلمة المرور غير صحيحة.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول - ساند</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css">
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class=" col-xl-4">
            <div class="card" style="margin-top: 20%;">
                <div class="card-body text-center d-flex flex-column align-items-center" style="background-color: #f2f0ff; margin-top: 0px;">
                    <form method="post" action="login.php">
                        <div class="mb-3">
                            <input class="form-control" type="email" name="email" placeholder="البريد الإلكتروني" required>
                        </div>
                        <div class="mb-3">
                            <input class="form-control" type="password" name="password" placeholder="كلمة المرور" required>
                        </div>
                        <div class="mb-3">
                            <button class="btn btn-primary shadow d-block w-100" type="submit">تسجيل الدخول</button>
                        </div>
                    </form>
                    <a class="text-muted" href="forget.php">نسيت كلمة المرور؟</a>
                    <br>
                    <a href="signup.php" class="btn btn-primary shadow d-block w-100">إنشاء حساب</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>

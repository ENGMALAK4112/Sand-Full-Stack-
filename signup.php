<?php
session_start();
include 'db_connection.php'; // ملف الاتصال بقاعدة البيانات

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // التحقق من وجود البريد الإلكتروني مسبقًا
    $sql = "SELECT * FROM Users WHERE Email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 0) {
        // إذا كان البريد الإلكتروني غير موجود، نقوم بإنشاء الحساب
        $sql = "INSERT INTO Users (Username, Email, Passwords) VALUES ('$username', '$email', '$password')";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['loggedin'] = true;
            $_SESSION['email'] = $email;
            header('Location: index.php'); // إعادة توجيه إلى الصفحة الرئيسية بعد التسجيل
        } else {
            echo "حدث خطأ أثناء التسجيل.";
        }
    } else {
        echo "البريد الإلكتروني مسجل بالفعل.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>إنشاء حساب - ساند</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css">
</head>
<body>
    <div class="container py-5">
        <div class="row d-flex justify-content-center">
            <div class="col-md-6 col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <h3 class="text-center">إنشاء حساب</h3>
                        <form method="post">
                            <div class="mb-3"><input class="form-control" type="text" name="username" placeholder="الاسم" required></div>
                            <div class="mb-3"><input class="form-control" type="email" name="email" placeholder="البريد الإلكتروني" required></div>
                            <div class="mb-3"><input class="form-control" type="password" name="password" placeholder="كلمة المرور" required></div>
                            <div class="mb-3"><button class="btn btn-primary d-block w-100" type="submit">إنشاء حساب</button></div>
                        </form>
                        <a href="login.php">لديك حساب؟ تسجيل الدخول</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit();
}
// الاتصال بقاعدة البيانات
include 'db_connection.php';

// التحقق من إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // إدخال البيانات في جدول contacts
    $sql = "INSERT INTO contacts (name, email, message, created_at) 
            VALUES ('$name', '$email', '$message', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "تم إرسال الرسالة بنجاح!";
    } else {
        echo "حدث خطأ: " . $sql . "<br>" . $conn->error;
    }
}

// إغلاق الاتصال
$conn->close();
?>
<!DOCTYPE html>
<html >
<head>
    <meta charset="UTF-8">
    <title>التواصل - ساند</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css">
    <link rel="stylesheet" href="style.css">

   <style>
    form{
        direction: rtl;
    }
   </style>
</head>
<body>
<header>
        <div class="logo">
            <img src="assets/img/logo.png" alt="شعار ساند">
        </div>
        <nav>
            <ul>
                <li><a href="pricing.php">نبذه عننا</a></li>
                <li><a href="contacts.php">التواصل</a></li>
                <li><a href="jops.php">الوظائف</a></li>
                <li><a href="services.php">الخدمات</a></li>
                <li><a href="projects.php">المشاريع</a></li>
                <li><a href="courses.php">الدورات</a></li>
                <li><a href="index.php">الرئيسية</a></li>
            </ul>
        </nav>
        <!-- تحقق مما إذا كان المستخدم قد سجل الدخول -->
        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
                    <a href="logout.php" class="login-btn">تسجيل الخروج</a>
                <?php else: ?>
        <a href="login.php" class="login-btn">تسجيل الدخول </a>
                <?php endif; ?>
    </header>
    <section >
                <div class="col-md-8 col-xl-6 text-center mx-auto">
                    <h2 class="fw-bold">كيف يمكنك الوصول إلينا</h2>
                </div>
            <div style="background-color: #f2f0ff; width: 800px; margin-left: 20%;" >
                        <form class="p-3 p-xl-4" method="post" action="contacts.php" data-bs-theme="light">
                            <div class="mb-3">
                                <input class="form-control" type="text" id="name-1" name="name" placeholder="الاسم">
                            </div>
                            <div class="mb-3">
                                <input class="form-control" type="email" id="email-1" name="email" placeholder="البريد الإلكتروني">
                            </div>
                            <div class="mb-3">
                                <textarea class="form-control" id="message-1" name="message" rows="6" placeholder="رسالتك"></textarea>
                            </div>
                            <div>
                                <button class="btn btn-primary shadow d-block w-100" type="submit" style=" background-color: #4a3b8b;border-radius: 10px;width: 20%;margin-top: 20px;margin-right: 0%;">إرسال</button>
                            </div>
                        </form>
            </div>
        </div>
    </section>
    <footer>
        <p>© 2024 جميع الحقوق محفوظة - موقع ساند</p>
    </footer>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/script.min.js"></script>
</body>

</html>

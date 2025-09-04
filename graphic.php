<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
}
// الاتصال بقاعدة البيانات
include 'db_connection.php';

// التحقق من إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $design_type = $_POST['design_type'];
    $details = $_POST['details'];
    $email = $_POST['email'];

    // إدخال البيانات في قاعدة البيانات
    $sql = "INSERT INTO design_requests (design_type, details, email, created_at) 
            VALUES ('$design_type', '$details', '$email', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "تم إرسال الطلب بنجاح!";
    } else {
        echo "حدث خطأ: " . $sql . "<br>" . $conn->error;
    }
}

// إغلاق الاتصال
$conn->close();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلب تصميم الجرافيك</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* تنسيق الصفحة بالكامل */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            direction: rtl;
            text-align: right;
        }

        /* تنسيق رأس الصفحة */
        header {
            background-color: #f4f4f4;
            direction: ltr;
        }
        footer{
            background-color: #f4f4f4;
             direction: ltr;
        }
        .container {
            width: 50%;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
            margin-bottom: 30px;
        }
        h4 {
            text-align: center;
            color: #4a3b8b;
            font-weight: bold;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input[type="email"], textarea, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btn {
            background-color: #4a3b8b;
            border-radius: 10px;
            width: 22%;
            margin-top: 20px;
            margin-right: 40%;
            font-size:100%;
        }

        .btn:hover {
            background-color: #d8c1f1;
            color: #574F9D;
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
    <div class="container">
        <h4>طلب تصميم الجرافيك</h4>
        <form action="graphic.php" method="post">
            <label for="design_type">نوع التصميم:</label>
            <select id="design_type" name="design_type">
                <option value="تصميم شعار">تصميم شعار</option>
                <option value="تصميم جرافيك">تصميم إعلان</option>
                <option value="تصميم جرافيك">تصميم واجة مستخدم (UI/UX)</option>
                <option value="تصميم جرافيك">تصميم رسوم متحركة</option>
            </select>

            <label for="details">تفاصيل الطلب:</label>
            <textarea id="details" name="details" rows="4" placeholder="أدخل أي تفاصيل إضافية"></textarea>

            <label for="email">البريد الإلكتروني:</label>
            <input type="email" id="email" name="email" placeholder="أدخل بريدك الإلكتروني">

            <button type="submit" class="btn">إرسال الطلب</button>
        </form>
    </div>

    <footer>
        <p>&copy; 2024 - جميع الحقوق محفوظة</p>
    </footer>
</body>
</html>

<?php 
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

}
// استيراد الاتصال بقاعدة البيانات
include 'db_connection.php';

// معالجة الطلب عند إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $website_type = $_POST['website_type'];
    $service_type = $_POST['service_type'];
    $email = $_POST['email'];
    $service_details = $_POST['service_details'];

    // استعلام لإدخال البيانات في قاعدة البيانات
    $sql = "INSERT INTO website_requests (website_type, service_type, email, service_details) 
            VALUES ('$website_type', '$service_type', '$email', '$service_details')";

    if ($conn->query($sql) === TRUE) {
        echo "تم إرسال الطلب بنجاح";
    } else {
        echo "خطأ: " . $sql . "<br>" . $conn->error;
    }
}

?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلب تطوير الموقع</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* تنسيقات CSS */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            direction: rtl;
            text-align: right;
        }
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
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        select, input[type="text"], input[type="email"], textarea, input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type="submit"] {
            background-color: #4a3b8b;
            border-radius: 10px;
            width: 20%;
            margin-top: 20px;
            margin-right: 40%;
            color: white;
        }
        input[type="submit"]:hover {
            background-color: #d8c1f1;
            color: #574F9D;
        }
        h4 {
            text-align: center;
            color: #4a3b8b;
            font-weight: bold;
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
    <h4>طلب تطوير المواقع</h4>
    <form method="post" action="webdevlop.php">
        <label for="website_type">نوع الموقع:</label>
        <select id="website_type" name="website_type">
            <option value="آخر">آخر</option>
            <option value="متجر إلكتروني">متجر إلكتروني</option>
            <option value="مدونة">موقع شخصي</option>
        </select>

        <label for="service_type">نوع الخدمة:</label>
        <select id="service_type" name="service_type">
            <option value="إصلاح عطل فني">إصلاح عطل فني</option>
            <option value="تطوير جديد">تطوير جديد</option>
        </select>

        <label for="email">البريد الإلكتروني:</label>
        <input type="email" id="email" name="email" placeholder="أدخل بريدك الإلكتروني" required>

        <label for="service_details">تفاصيل الخدمة:</label>
        <textarea id="service_details" name="service_details" rows="4" placeholder="أدخل تفاصيل الخدمة المطلوبة"></textarea>

        <input type="submit" value="إرسال الطلب">
    </form>
</div>
<footer>
        <p>© 2024 جميع الحقوق محفوظة - موقع ساند</p>
    </footer>
</body>
</html>

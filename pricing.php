<?php
session_start();
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
}
?>
<!DOCTYPE html>
<html >
<head>
    <meta charset="UTF-8">
    <title>نبذة عننا- ساند</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .her{
            padding: 10%;
            text-align: center;
            color: white;
            font-size: 100%;
            background-color: #574F9D;
            border-radius: 10px;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px; 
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
        <section class="her" >
            <p> نحن في ساند نعمل على تقديم الدعم الشامل لخريجي تخصص الحاسب نقدم دورات تدريبية وورش عمل لتطوير المهارات<br> بالاضافة الى خدمات تصميم وتطوير المواقع وحلول الجرافيك والشعارات .</p>
        </section>
    <footer>
        <p>© 2024 جميع الحقوق محفوظة - موقع ساند</p>
        <div class="container" style="display: flex;justify-content: center;align-items: center;">
    </div>
       
    </footer>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/script.min.js"></script>
</body>

</html>

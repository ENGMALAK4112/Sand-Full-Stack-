<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ساند - الصفحة الرئيسية</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css">
    <link rel="stylesheet" href="style.css">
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

    <section class="hero">
        <div class="hero-text">
            <h2>مرحباً بك في ســــاند</h2>
            <p>رحلتك نحو مستقبل تقني مشرق تبدأ من هنا. موقع ساند هو رفيق لكل خريج في تخصص الحاسب، نسعى لتوفير الدعم اللازم لتطوير مهاراتك التقنية.</p>
            <a href="browse.php" class="start-btn">تصفح الموقع</a>
        </div>
        <div class="hero-image">
            <img src="assets/img/education_landing_pages_isolated_white_background_isometry_660230 (2).jpg" alt="صورة ترحيبية" width="400px;">
        </div>
    </section>

    <footer>
        <p style="margin-top: 20px;">© 2024 جميع الحقوق محفوظة - موقع ساند</p>
    </footer>

</body>
</html>

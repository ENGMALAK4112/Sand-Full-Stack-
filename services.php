<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit();
}
// استيراد الاتصال بقاعدة البيانات
include 'db_connection.php';

// جلب البيانات من قاعدة البيانات
$sql = "SELECT * FROM services"; // عدل الجدول ليعكس البيانات المطلوبة
$result = $conn->query($sql);

// التحقق من نجاح الاستعلام
if (!$result) {
    die("خطأ في الاستعلام: " . $conn->error);
}
?>
<!DOCTYPE html>
<html >
<head>
    <meta charset="UTF-8">
    <title>الخدمات المقدمة- ساند</title>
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
<div class="container py-5" style="margin-top:0%;">
    <div class="row">
        <?php
        // التحقق من وجود نتائج
        if ($result->num_rows > 0) {
            // عرض كل خدمة
            while ($row = $result->fetch_assoc()) {
                ?>
                <div class="col-md-4 mb-4">
                    <div class="service-card shadow-sm">
                        <img src="assets/img/ser_img/<?php echo $row['ServiceID']; ?>.png" alt="<?php echo $row['Title']; ?>">
                        <h5><?php echo $row['Title']; ?></h5>
                        <p><?php echo $row['Descriptions']; ?></p>
                         <!-- زر المزيد من التفاصيل بناءً على نوع الخدمة -->
                        <?php if ($row['Title'] == 'ورش العمل') { ?>
                            <a href="work.php" class="btn">المزيد من التفاصيل</a>
                        <?php } elseif ($row['Title'] == 'تطوير المواقع') { ?>
                            <a href="webdevlop.php" class="btn">المزيد من التفاصيل</a>
                        <?php } elseif ($row['Title'] == 'تصميم الجرافيك') { ?>
                            <a href="graphic.php" class="btn">المزيد من التفاصيل</a>
                        <?php } else { ?>
                            <a href="#" class="btn">المزيد من التفاصيل</a>
                        <?php } ?>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p>لا توجد خدمات متاحة.</p>";
        }
        ?>
    </div>
</div>
<footer>
        <p style="margin-top: 20px;">© 2024 جميع الحقوق محفوظة - موقع ساند</p>
    </footer>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>

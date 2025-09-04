<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.php');
    exit();
}
// استيراد الاتصال بقاعدة البيانات
include 'db_connection.php';

$sql = "SELECT * FROM courses";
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
    <title>الدورات- ساند</title>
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
            // عرض كل دورة
            while ($row = $result->fetch_assoc()) {
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="assets/img/<?php echo $row['CourseID']; ?>.png" class="card-img-top" alt="<?php echo $row['CourseName']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $row["CourseName"]; ?></h5>
                            <p class="card-text"><?php echo $row["Descriptions"]; ?></p>
                            <?php if ($row["IsPaid"]) { ?>
                                <p class="text-muted">السعر: <?php echo $row["Price"]; ?>ر.س</p>
                                <button class="btn btn-primary w-50">اشترك الآن</button>
                            <?php } else { ?>
                                <button class="btn btn-success w-50">مجانية</button>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p>لا توجد دورات متاحة.</p>";
        }
        ?>
    </div>
</div>

<footer>
    <p>© 2024 جميع الحقوق محفوظة - موقع ساند</p>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
}
// الاتصال بقاعدة البيانات
include 'db_connection.php';

// جلب جميع المشاريع
$result = $conn->query("SELECT * FROM projects ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جميع المشاريع - ساند</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            direction: rtl;
            background-color: #f7f7f7;
        }
        .container {
            margin-top: 30px;
        }
        .project {
            border: 1px solid #ddd;
            border-radius: 10px;
            background-color: #fff;
            padding: 15px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease-in-out;
            height: auto;
        }
        .project:hover {
            transform: translateY(-10px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }
        .project img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        .project h3 {
            font-size: 18px;
            font-weight: bold;
            color: #4a3b8b;
            margin-bottom: 10px;
        }
        .btn-details {
            background-color: #4a3b8b;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .btn-details:hover {
            background-color: #3b3171;
        }
        .description {
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3; /* عدد الأسطر المعروضة */
            -webkit-box-orient: vertical;
        }
        .read-more {
            color: #007bff;
            cursor: pointer;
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
    <h1 class="text-center">جميع المشاريع</h1>

    <!-- عرض المشاريع -->
    <div class="row">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="col-md-3 mb-4">
                <div class="project">
                    <img src="uploads/<?php echo $row['project_image']; ?>" alt="صورة المشروع">
                    <h3><?php echo $row['project_name']; ?></h3>
                    <p class="description"><?php echo $row['description']; ?></p>
                    <span class="read-more" onclick="toggleDescription(this)">قراءة المزيد</span>
                    <br>
                    <br>
                    <a href="project_details.php?id=<?php echo $row['id']; ?>" class="btn-details">التفاصيل</a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script>
    function toggleDescription(element) {
        var description = element.previousElementSibling;
        if (description.style.webkitLineClamp === '3') {
            description.style.webkitLineClamp = 'unset'; // عرض الوصف بالكامل
            element.innerText = 'إظهار أقل';
        } else {
            description.style.webkitLineClamp = '3'; // تقليص الوصف
            element.innerText = 'قراءة المزيد';
        }
    }
</script>

<script src="assets/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>

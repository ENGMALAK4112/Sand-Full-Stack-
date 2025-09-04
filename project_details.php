<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
}
// الاتصال بقاعدة البيانات
include 'db_connection.php';

// التحقق من وجود معرف المشروع في الرابط
if (isset($_GET['id'])) {
    $project_id = $_GET['id'];

    // جلب تفاصيل المشروع من قاعدة البيانات بناءً على معرف المشروع
    $stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // التحقق من العثور على المشروع
    if ($result->num_rows > 0) {
        $project = $result->fetch_assoc();
    } else {
        echo "لم يتم العثور على المشروع.";
        exit;
    }
} else {
    echo "معرّف المشروع غير موجود.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل المشروع - <?php echo $project['project_name']; ?></title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            direction: rtl;
            background-color: #f7f7f7;
        }
        .container {
            margin-top: 0px;
            padding: 50px;
        }
        .project-details {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .project-details img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }
        .project-details h1 {
            font-size: 24px;
            font-weight: bold;
            color: #4a3b8b;
            margin-bottom: 15px;
        }
        .project-details p {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 10px;
        }
        .project-details .btn-file {
            background-color: #4a3b8b;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .project-details .btn-file:hover {
            background-color: #3b3171;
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
    <div class="project-details">
        <img src="uploads/<?php echo $project['project_image']; ?>" alt="صورة المشروع">
        <p><strong>صاحب/ة المشروع:</strong></p>
        <h1><?php echo $project['name']; ?></h1>
        <p><strong>اسم المشروع:</strong></p>
        <h1><?php echo $project['project_name']; ?></h1>
        <p><strong>وصف المشروع:</strong></p>
        <p><?php echo $project['description']; ?></p>
        <p><strong>التقنيات المستخدمة:</strong></p>
        <p><?php echo $project['technologies']; ?></p>
        <?php if ($project['project_file']): ?>
            <a href="uploads/<?php echo $project['project_file']; ?>" class="btn-file" download>تحميل ملف المشروع</a>
        <?php endif; ?>
    </div>
</div>

<script src="assets/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>

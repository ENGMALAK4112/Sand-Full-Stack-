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
    $project_name = $_POST['project_name'];
    $description = $_POST['description'];
    $technologies = $_POST['technologies'];
    $project_file = $_FILES['project_file']['name'];
    $project_image = $_FILES['project_image']['name'];

    // رفع الملفات
    $target_dir = "uploads/";
    $target_file_project = $target_dir . basename($_FILES["project_file"]["name"]);
    $target_file_image = $target_dir . basename($_FILES["project_image"]["name"]);

    // رفع الملف والصورة
    move_uploaded_file($_FILES["project_file"]["tmp_name"], $target_file_project);
    move_uploaded_file($_FILES["project_image"]["tmp_name"], $target_file_image);

    // إدخال البيانات في قاعدة البيانات
    $sql = "INSERT INTO projects (name, project_name, description, technologies, project_file, project_image, created_at) 
            VALUES ('$name', '$project_name', '$description', '$technologies', '$project_file', '$project_image', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "تم إضافة المشروع بنجاح!";
    } else {
        echo "حدث خطأ: " . $sql . "<br>" . $conn->error;
    }
}

// تحديد عدد المشاريع المعروضة
$limit = 4;

// جلب أول 4 مشاريع من قاعدة البيانات
$result = $conn->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT $limit");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>المشاريع - ساند</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .more-btn {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        .container-pro {
            width: 70%;
            margin: 0 auto;
            background-color: #f4f4f4;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
            margin-bottom: 30px;
        }
        button {
            background-color: #4a3b8b;
            border-radius: 10px;
            width: 20%;
            margin-top: 20px;
            margin-right: 40%;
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
        .truncate {
            display: block;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            max-height: 80px;
        }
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
        <h1 class="text-center">المشاريع</h1>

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

        <!-- زر المزيد من المشاريع -->
        <div class="more-btn">
            <a href="allprojects.php" class="btn btn-primary">المزيد من المشاريع</a>
        </div>
        <hr>
        <!-- نموذج إضافة مشروع جديد -->
        <div class="container-pro">
        <h4>إضافة مشروع جديد</h4>
        <form action="projects.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">الاسم:</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="project_name" class="form-label">اسم المشروع:</label>
                <input type="text" class="form-control" id="project_name" name="project_name" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">الوصف:</label>
                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="technologies" class="form-label">التقنيات المستخدمة:</label>
                <input type="text" class="form-control" id="technologies" name="technologies" required>
            </div>
            <div class="mb-3">
                <label for="project_file" class="form-label">إضافة ملف المشروع:</label>
                <input type="file" class="form-control" id="project_file" name="project_file">
            </div>
            <div class="mb-3">
                <label for="project_image" class="form-label">إضافة صورة المشروع:</label>
                <input type="file" class="form-control" id="project_image" name="project_image" required>
            </div>
            <button type="submit" class="btn btn-primary">إرسال</button>
        </form>
    </div>
</div>
<footer>
        <p style="margin-top: 20px;">© 2024 جميع الحقوق محفوظة - موقع ساند</p>
</footer>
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

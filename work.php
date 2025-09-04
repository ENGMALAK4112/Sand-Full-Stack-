
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

}
// الاتصال بقاعدة البيانات
include 'db_connection.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // استلام البيانات من النموذج
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = isset($_POST['phone']) ? $_POST['phone'] : null;
    $workshopID = $_POST['workshop'];

    // الاتصال بقاعدة البيانات
    $conn = new mysqli("localhost", "root", "", "SandDb");

    // التحقق من الاتصال
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // إدخال التسجيل في جدول جديد (مثال: WorkshopRegistrations)
    $sql = "INSERT INTO WorkshopRegistrations (Name, Email, Phone, WorkshopID) VALUES ('$name', '$email', '$phone', '$workshopID')";

    if ($conn->query($sql) === TRUE) {
        echo "تم التسجيل بنجاح!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// استعلام لجلب الورش من جدول Workshops
$sql = "SELECT WorkshopID, WorkshopName, Descriptions, Datework FROM Workshops";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورش العمل القادمة</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
            direction: rtl;
            text-align: right;
        }

        header {
            background-color: #f7f7f7;
            direction: ltr;
        }
        footer{
            background-color: #f7f7f7;
            direction: ltr;
        }
        .container {
            margin-top: 30px;
        }

        .workshop-section {
            background-color: #4a3b8b;
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: center;
        }

        .workshop-section h2 {
            margin-bottom: 20px;
        }

        .card-w {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .card-w h4 {
            color: #4a3b8b;
            margin-bottom: 20px;
            font-weight: bold;
            font-size:20px;
        }

        .workshop-item {
            padding: 10px;
        }

        .btn {
            background-color: #4a3b8b;
            border-radius: 10px;
            width: 20%;
            margin-top: 20px;
            margin-right: 40%;
        }
        .form-check-label{
            margin-right: 20px;
            font-weight: none;
        }
        .form-group-label{
            font-weight: bold;
        }
        .workk p{
            font-weight: bold;
            margin-bottom: 0px;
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
        <div class="row justify-content-center"> 
            <!-- نموذج التسجيل -->
            <div class="col-md-8">
                <div class="card-w">
                    <!-- عنوان الورش -->
                    <h4>ورش العمل القادمة</h4>
                    
                    <!-- عرض الورش المتاحة -->
                    <div class="workk">
                        <?php
                        // التحقق من وجود ورش عمل
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<div>
                                         <p>" . $row["WorkshopName"] . "</p>
                                        التاريخ:" . $row["Datework"] . "
                                      </div><br>";
                            }
                        } else {
                            echo "<p>لا توجد ورش عمل متاحة حاليا</p>";
                        }
                        ?>
                    <h4>نموذج التسجيل</h4>
                    <form action="work.php" method="POST">
                        <div class="form-group">
                            <label class="form-group-label" for="name">الاسم:</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="ادخل اسمك" required>
                        </div>
                        <div class="form-group">
                            <label class="form-group-label" for="email">البريد الإلكتروني:</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="ادخل بريدك الإلكتروني" required>
                        </div>
                        <div class="form-group">
                            <label class="form-group-label" for="phone">رقم الجوال (اختياري):</label>
                            <input type="text" class="form-control" id="phone" name="phone" placeholder="ادخل رقم جوالك">
                        </div>
                        <!-- اختيار ورشة العمل -->
                        <div class="form-group">
                            <h5>اختر الورشة:</h5>
                            <?php
                            // إضافة أزرار الراديو للاختيار من الورش المتاحة
                            if ($result->num_rows > 0) {
                                $result->data_seek(0); // إعادة المؤشر إلى بداية النتائج
                                while ($row = $result->fetch_assoc()) {
                                    echo "<div class='form-check'>
                                            <input class='form-check-input' type='radio' id='workshop" . $row["WorkshopID"] . "' name='workshop' value='" . $row["WorkshopID"] . "' required>
                                            <label class='form-check-label' for='workshop" . $row["WorkshopID"] . "'>" . $row["WorkshopName"] . "</label>
                                          </div>";
                                }
                            } else {
                                echo "<p>لا توجد ورش عمل للاختيار</p>";
                            }
                            ?>
                        </div>

                        <button type="submit" class="btn">تسجيل</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2024 جميع الحقوق محفوظة - موقع ساند</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<?php
$conn->close();
?>
</body>
</html>



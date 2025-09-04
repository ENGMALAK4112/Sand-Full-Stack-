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
    <title>ساند - تصفح الموقع</title>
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
            <div class="container  py-5"style="margin-top:0%;" >
                <div class="row" style="border-radius: -51px;">
                    <div class="col-md-8 col-xl-6 text-center mx-auto">
                        <h3 class="fw-bold">نحو مستقبل تقني مشرق-اكتشف خدماتنا</h3>
                    </div>
                </div>
                <div class="py-5 p-lg-5">
                    <div class="row row-cols-1 row-cols-md-2 mx-auto" style="max-width: 800px;">
                        <div class="col mb-5">
                            <div class="card shadow-sm">
                                <div class="card-body px-4 py-5 " style="background: #f2f0ff; border-radius: 15px;">
                                    <div class="bs-icon-lg d-flex justify-content-center align-items-center mb-3 bs-icon"
                                        style="top: 1rem;right: 1rem;position: absolute;">
                                    </div>
                                    <img src="assets/img/proj.png" alt=" عرض المشاريع" style=" width: 80%;">
                                    <h5 class="fw-bold card-title" style="color: #574f9d ;text-align: center;">
                                        عرض المشاريع</h5>
                                    <p style="color:black ;text-align: center;font-size: 16px;font-weight: bold;margin-top: 29px;margin-right: -6px;margin-bottom: 53px;height: 61.7812px;">انظم الى مجتمع من المبدعين التقنيين واستعرض مشاريعك للحصول على فرص مهنية مميزه</p>
                                    <div>
                                        <a href="projects.php" class="brows-btn">استكشف المزيد</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col mb-5">
                            <div class="card shadow-sm">
                                <div class="card-body px-4 py-5 " style="background: #f2f0ff; border-radius: 15px;">
                                    <div class="bs-icon-lg d-flex justify-content-center align-items-center mb-3 bs-icon"
                                        style="top: 1rem;right: 1rem;position: absolute;">
                                    </div>
                                    <img src="assets/img/cours.png" alt=" الدورات التدريبية" style=" width: 120%;">
                                    <h5 class="fw-bold card-title" style="color: #574f9d ;text-align: center;">
                                       الدورات التدريبية</h5>
                                    <p style="color:black ;text-align: center;font-size: 16px;font-weight: bold;margin-top: 29px;margin-right: -6px;margin-bottom: 53px;height: 61.7812px;">استكشف مجموعة متنوعه من الدورات المجانية والمدفوعه في البرمجة والذكاد الاصطناعي وغيرها</p>
                                    <div>
                                        <a href="courses.php" class="brows-btn">استكشف المزيد</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col mb-4">
                            <div class="card shadow-sm">
                                <div class="card-body px-4 py-5 " style="background: #f2f0ff; border-radius: 15px;">
                                    <div class="bs-icon-lg d-flex justify-content-center align-items-center mb-3 bs-icon"
                                        style="top: 1rem;right: 1rem;position: absolute;">
                                    </div>
                                    <img src="assets/img/jops.png" alt=" الوظائف" style=" width: 80%;">
                                    <h5 class="fw-bold card-title" style="color: #574f9d ;text-align: center;">
                                      الوظائف</h5>
                                    <p style="color:black ;text-align: center;font-size: 16px;font-weight: bold;margin-top: 29px;margin-right: -6px;margin-bottom: 53px;height: 61.7812px;">هل تبحث عن خطوة جديدة في مسيرتك المهنية ؟ تصفح أحدث الوظائف في عالم التكنولوجيا وابحث عن الفرصه المثالية لك</p>
                                    <div>
                                        <a href="...." class="brows-btn">استكشف المزيد</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col mb-4">
                            <div class="card shadow-sm">
                                <div class="card-body px-4 py-5 " style="background: #f2f0ff; border-radius: 15px;">
                                    <div class="bs-icon-lg d-flex justify-content-center align-items-center mb-3 bs-icon"
                                        style="top: 1rem;right: 1rem;position: absolute;">
                                    </div>
                                    <img src="assets/img/serv.png" alt=" الخدمات والتطوير" style=" width: 90%;">
                                    <h5 class="fw-bold card-title" style="color: #574f9d ;text-align: center;">
                                       الخدمات والتطوير</h5>
                                    <p style="color:black ;text-align: center;font-size: 16px;font-weight: bold;margin-top: 29px;margin-right: -6px;margin-bottom: 53px;height: 61.7812px;">احصل على خدمات تصميم المواقع وتطويرها ، اصلاح الاعطال الفنية وتصميم الشعارات</p>
                                <div>
                                    <a href="services.php" class="brows-btn">استكشف المزيد</a>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
   <footer>
        <p>© 2024 جميع الحقوق محفوظة - موقع ساند</p>
    </footer>
</body>
</html>
<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // التحقق من وجود البريد الإلكتروني في قاعدة البيانات
    $sql = "SELECT * FROM Users WHERE Email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // إنشاء رمز فريد
        $token = bin2hex(random_bytes(50));
        $expires_at = date("Y-m-d H:i:s", strtotime('+1 hour'));

        // إدخال الرمز في جدول password_resets
        $sql = "INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $email, $token, $expires_at);
        $stmt->execute();

        // إرسال البريد الإلكتروني
        $reset_link = "http://yourwebsite.com/reset_password.php?token=" . $token;

        $subject = "إعادة تعيين كلمة المرور";
        $message = "مرحباً،\n\nلإعادة تعيين كلمة المرور الخاصة بك، يرجى النقر على الرابط التالي:\n" . $reset_link . "\n\nإذا لم تطلب إعادة تعيين كلمة المرور، يرجى تجاهل هذا البريد الإلكتروني.";

        $headers = "From: no-reply@yourwebsite.com\r\n";

        if (mail($email, $subject, $message, $headers)) {
            $success_message = "تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني.";
        } else {
            $error_message = "حدث خطأ أثناء إرسال البريد الإلكتروني.";
        }
    } else {
        $error_message = "إذا كان البريد الإلكتروني مرتبطًا بحساب، ستتلقى رسالة لإعادة تعيين كلمة المرور.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>نسيت كلمة المرور - ساند</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-5">
        <div class="row d-flex justify-content-center">
            <div class="col-md-6 col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <h3 class="text-center">نسيت كلمة المرور</h3>
                        <?php if (isset($success_message)): ?>
                            <div class="alert alert-success">
                                <?php echo $success_message; ?>
                            </div>
                        <?php endif; ?>
                        <?php if (isset($error_message)): ?>
                            <div class="alert alert-info">
                                <?php echo $error_message; ?>
                            </div>
                        <?php endif; ?>
                        <form method="post">
                            <div class="mb-3">
                                <input class="form-control" type="email" name="email" placeholder="البريد الإلكتروني" required>
                            </div>
                            <div class="mb-3">
                                <button class="btn btn-primary d-block w-100" type="submit">إرسال</button>
                            </div>
                        </form>
                        <a href="login.php">تسجيل الدخول</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

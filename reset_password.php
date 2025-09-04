<?php
include 'db_connection.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // التحقق من الرمز ووقت انتهاء الصلاحية
    $sql = "SELECT * FROM password_resets WHERE token = ? AND expires_at > NOW()";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // الرمز صالح
        $row = $result->fetch_assoc();
        $email = $row['email'];

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $new_password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            if ($new_password == $confirm_password) {
                // تحديث كلمة المرور في جدول Users
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $sql = "UPDATE Users SET Passwords = ? WHERE Email = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ss", $hashed_password, $email);
                $stmt->execute();

                // حذف الرمز من جدول password_resets
                $sql = "DELETE FROM password_resets WHERE email = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("s", $email);
                $stmt->execute();

                $success_message = "تم إعادة تعيين كلمة المرور بنجاح.";
            } else {
                $error_message = "كلمتا المرور غير متطابقتين.";
            }
        }
    } else {
        $error_message = "الرمز غير صالح أو منتهي الصلاحية.";
    }
} else {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>إعادة تعيين كلمة المرور - ساند</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
</head>
<body>
    <div class="container py-5">
        <div class="row d-flex justify-content-center">
            <div class="col-md-6 col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <h3 class="text-center">إعادة تعيين كلمة المرور</h3>
                        <?php if (isset($success_message)): ?>
                            <div class="alert alert-success">
                                <?php echo $success_message; ?>
                            </div>
                            <a href="login.php" class="btn btn-primary d-block w-100">تسجيل الدخول</a>
                        <?php elseif (isset($error_message)): ?>
                            <div class="alert alert-danger">
                                <?php echo $error_message; ?>
                            </div>
                            <a href="forget.php" class="btn btn-secondary d-block w-100">طلب رمز جديد</a>
                        <?php else: ?>
                            <form method="post">
                                <div class="mb-3">
                                    <input class="form-control" type="password" name="password" placeholder="كلمة المرور الجديدة" required>
                                </div>
                                <div class="mb-3">
                                    <input class="form-control" type="password" name="confirm_password" placeholder="تأكيد كلمة المرور" required>
                                </div>
                                <div class="mb-3">
                                    <button class="btn btn-primary d-block w-100" type="submit">إعادة تعيين</button>
                                </div>
                            </form>
                        <?php endif; ?>
                        <a href="login.php">تسجيل الدخول</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

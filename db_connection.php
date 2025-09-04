<?php
$host = "localhost";
$user = "root"; // افتراضي في XAMPP
$password = "";
$database = "SandDb";

// الاتصال بقاعدة البيانات
$conn = new mysqli($host, $user, $password, $database);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
?>

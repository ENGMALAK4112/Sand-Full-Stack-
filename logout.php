<?php
session_start();

// إنهاء الجلسة
session_unset();
session_destroy();

// إعادة توجيه المستخدم إلى الصفحة الرئيسية
header('Location: index.php');
exit();
?>

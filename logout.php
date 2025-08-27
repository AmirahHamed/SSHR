<?php
// بدء الجلسة
session_start();

// التحقق من وجود جلسة
if (isset($_SESSION['user_id'])) {
    // حذف جميع بيانات الجلسة
    session_unset();
    session_destroy();
}

// إعادة توجيه المستخدم إلى صفحة تسجيل الدخول أو الصفحة الرئيسية
header("Location: login.php");
exit();
?>

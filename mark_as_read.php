<?php
// الاتصال بقاعدة البيانات
$con = new mysqli('localhost', 'root', '', 'HearingAssistDB');

// التحقق من الاتصال
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// تحديث حالة الإشعارات كمقروءة
$sql = "UPDATE notifications SET is_read = 1 WHERE is_read = 0";
$con->query($sql);

echo json_encode(["status" => "success"]);
?>

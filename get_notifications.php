<?php
// الاتصال بقاعدة البيانات
$con = new mysqli('localhost', 'root', '', 'HearingAssistDB');

// التحقق من الاتصال
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// جلب الإشعارات من قاعدة البيانات
$sql = "SELECT id, title, content, is_read, created_at FROM notifications ORDER BY created_at DESC LIMIT 10";
$result = $con->query($sql);

$notifications = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }
}

// إعادة البيانات بتنسيق JSON
header('Content-Type: application/json');
echo json_encode($notifications);
?>

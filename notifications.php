<?php
session_start();
$user_id = $_SESSION['user_id']; // تأكد أن المستخدم مسجل دخول

$conn = new mysqli("localhost", "root", "", "your_database_name");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT message, created_at FROM user_notifications WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 10";
$result = $conn->query($sql);

$notifications = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }
}
echo json_encode($notifications);
?>

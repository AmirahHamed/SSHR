<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'your_database_name'; // غيّرها

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT COUNT(*) as count FROM notifications";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

echo $row['count'];
?>

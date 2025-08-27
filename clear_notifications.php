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

$conn->query("DELETE FROM notifications");
echo "cleared";
?>

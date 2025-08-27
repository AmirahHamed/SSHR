<?php
$conn = new mysqli("localhost", "root", "", "your_database_name");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT message, created_at FROM notifications ORDER BY created_at DESC LIMIT 10";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div style='padding: 5px 0; border-bottom: 1px solid #ccc;'>
                <strong>{$row['message']}</strong><br>
                <small style='color: gray;'>{$row['created_at']}</small>
              </div>";
    }
} else {
    echo "No notifications.";
}
$conn->close();
?>

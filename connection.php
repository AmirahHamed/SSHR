
<?php
$host = 'localhost';
$db   = 'HearingAssistDB';    // ← غيّر هذا لاسم قاعدة بياناتك
$user = 'root';      // ← غيّر هذا لاسم المستخدم لقاعدة البيانات
$pass = '';      // ← غيّر هذا لكلمة المرور
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // تفعيل الأخطاء
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // جلب البيانات كمصفوفة
    PDO::ATTR_EMULATE_PREPARES   => false,                  // أمان ضد SQL injection
];

try {
    $conn = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

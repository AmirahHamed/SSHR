<?php
session_start();
$host = 'localhost';
$dbname = 'hearingassistdb';
$user = 'root';
$pass = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}

$msg = "";

// التحقق من الرمز
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE reset_token = ? AND token_expire > NOW()");
    $stmt->execute([$token]); // ← هذا هو التعديل الصحيح
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $msg = "<div class='error'>Invalid or expired token.</div>";
    }
} else {
    header("Location: forgetpassword.php");
    exit;
}

// معالجة طلب إعادة تعيين كلمة المرور
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['password'])) {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, token_expire = NULL WHERE reset_token = ?");
    $stmt->execute([$password, $token]); // ← هذا هو التعديل الصحيح

    $msg = "<div class='success'>Your password has been reset successfully. <a href='login.php'>Login here</a></div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .reset-container {
            background-color: #fff;
            padding: 25px 35px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 100%;
        }
        .reset-container h2 {
            margin-bottom: 15px;
            font-size: 24px;
        }
        .reset-container form {
            display: flex;
            flex-direction: column;
        }
        .reset-container input {
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .reset-container button {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .reset-container button:hover {
            background-color: #0056b3;
        }
        .reset-container .error {
            color: red;
            margin-bottom: 10px;
        }
        .reset-container .success {
            color: green;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="reset-container">
    <h2 style="color:#000">Reset Password</h2>
    <?= $msg ?>

    <?php if (!isset($user) || $msg): ?>
        <p>If you have an active reset token, try again from the <a href="forgetpassword.php">forgot password page</a>.</p>
    <?php else: ?>
        <form method="POST">
            <input type="password" name="password" placeholder="Enter new password" required>
            <button type="submit">Reset Password</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>

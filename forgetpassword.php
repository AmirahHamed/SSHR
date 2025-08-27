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

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $token = bin2hex(random_bytes(16));
        $stmt = $conn->prepare("UPDATE users SET reset_token = ?, token_expire = NOW() + INTERVAL 1 HOUR WHERE email = ?");
        $stmt->execute([$token, $email]);

        $resetLink = "http://localhost/reset_password1.php?token=$token";

        echo "
        <script src='https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js'></script>
        <script>
            emailjs.init('gEcmTybUnyufrTDKg');
            emailjs.send('service_61couhg', 'template_n2dgyts', {
                reset_link: '$resetLink',
                email: '$email'
            }).then(function() {
                alert('Reset link sent to your email.');
            }, function(error) {
                alert('Failed to send reset email. Try again.');
                console.error(error);
            });
        </script>";
    } else {
        $msg = "<div class='error'>No account found with that email.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="css/style.css">
  
</head>
<body class="fade-in">
    <div class="preloader">
        <div class="loader"><hr><hr></div>
    </div>

    <header>
        <div class="logo">
            ASR <img src="11.png" alt="Logo" class="log">
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="login.php">LOGIN</a></li>
                <li><a href="signup.php">SIGNUP</a></li>
            </ul>
        </nav>
    </header>

    <div class="signup-container">
        <h2>Forgot Password</h2>

        <?= $msg ?>

        <form method="POST">
            <div class="input-group">
                <i class="fa fa-envelope"></i>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <button type="submit" class="signup-btn">Send Reset Link</button>
            <div class="links">
                Remembered? <a href="index.php">Login</a>
            </div>
        </form>
    </div>


</body>
</html>

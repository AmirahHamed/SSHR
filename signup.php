<?php
$success = $error = "";

$host = "localhost";
$dbname = "HearingAssistDB";
$username = "root"; 
$password = "";     

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $pass = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    if ($pass !== $confirm) {
        $error = "Passwords do not match!";
    } else {
      
        $stmt = $conn->prepare("SELECT * FROM Users WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $error = "Email already registered!";
        } else {
            $hashed = password_hash($pass, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO Users (Name, Email, Password) VALUES (?, ?, ?)");
            $insert->bind_param("sss", $name, $email, $hashed);
            if ($insert->execute()) {
                $success = "Account created successfully!";
            } else {
                $error = "Error creating account.";
            }
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="fade-in">

  <div class="preloader">
    <div class="loader"><hr><hr></div>
  </div>

  <header>
    <div class="logo">ASR <img src="11.png" alt="Logo" class="log"></div>
    <nav>
      <ul class="nav-links">
        <li><a href="login.php">Login</a></li>

      </ul>
    </nav>
  </header>

  <div class="signup-container">
    <h2>Hello!<br>Register to get started</h2>

    <?php if ($success): ?>
      <div class="flash success"><?= $success ?></div>
    <?php elseif ($error): ?>
      <div class="flash error"><?= $error ?></div>
    <?php endif; ?>

    <form id="signup-form" method="POST" action="">
      <div class="input-group">
        <i class="fa fa-users"></i>
        <input type="text" placeholder="Username" name="username" required>
      </div>
      <div class="input-group">
        <i class="fa fa-envelope"></i>
        <input type="email" placeholder="Email" name="email" required>
      </div>
      <div class="input-group">
        <i class="fa fa-lock"></i>
        <input type="password" placeholder="Password" name="password" required>
      </div>
      <div class="input-group">
        <i class="fa fa-lock"></i>
        <input type="password" placeholder="Confirm password" name="confirm_password" required>
      </div>

      <button type="submit" class="signup-btn">Register</button>

      <div class="divider" style="margin: 20px 0; display: flex; align-items: center;">
        <hr style="flex: 1; border: none; height: 1px; background: #ccc;">
        <span style="margin: 0 10px; color: #ffffff;">Or Register with</span>
        <hr style="flex: 1; border: none; height: 1px; background: #ccc;">
      </div>

      <div class="social-icons" style="display: flex; justify-content: center;">
        
      </div>

      <div class="links" style="margin-top: 20px;">
        <p class="register-text">Already have an account? <a href="login.php">Login Now</a></p>
      </div>
    </form>
  </div>

  <footer>
    <p>&copy; 2025 All rights reserved to Digital Code Hub.</p>
  </footer>

  <script src="script.js"></script>
</body>
</html>

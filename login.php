<?php
session_start();

$host = "localhost";
$dbname = "HearingAssistDB";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $pass = trim($_POST["password"]);
    $user_type = $_POST["user_type"];
    $table = ($user_type == 'admin') ? 'Admins' : 'Users';

    $stmt = $conn->prepare("SELECT * FROM $table WHERE Email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($pass, $user["Password"])) {
            $_SESSION["user_id"] = $user[($user_type == 'admin') ? "AdminID" : "UserID"];
            $_SESSION["user_type"] = $user_type;
            $_SESSION["name"] = $user["Name"];

           
            if ($user_type == 'admin') {
                header("Location: Admin/manage_users.php");
            } else {
                header("Location: Dashboard.php");
            }
            exit();
        } else {
            $error = "Wrong password!";
        }
    } else {
        $error = "User not found!";
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php if (!empty($error)): ?>
<script>
    alert("<?= $error ?>");
</script>
<?php endif; ?>

<div class="preloader">
  <div class="loader"><hr></hr><hr></hr></div>
</div>

<header>
  <div class="logo">
    ASR <img src="11.png" alt="Logo" class="log">
  </div>
  <nav>
    <ul class="nav-links">
      <li><a href="signup.php">Signup</a></li>
    </ul>
  </nav>
</header>

<div class="login-container">
  <h2>Welcome back!<br>Glad to see you, Again!</h2>

  <form id="login-form" method="POST" action="">
    <div class="input-group">
      <i class="fa fa-envelope"></i>
      <input id="email" name="email" type="email" placeholder="Enter your email" required>
    </div>

    <div class="input-group" style="position: relative;">
      <i class="fa fa-lock"></i>
      <input id="password" name="password" type="password" placeholder="Enter your password" required style="padding-right: 40px;">
      <i class="fa-solid fa-eye toggle-password" onclick="togglePassword()" style="
        position: absolute;
        left: 330px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;"></i>
    </div>

    <div class="input-group">
      <i class="fa fa-users"></i>
      <select id="userType" name="user_type" required>
        <option value="" disabled selected>User Type</option>
        <option value="user">User</option>
        <option value="admin">Admin</option>
      </select>
    </div>

    <div class="remember-forgot" style="justify-content: flex-end;">
      <a href="forgetpassword.php">Forgot Password?</a>
    </div>

    <button class="login-btn" type="submit">Login</button>

    <div class="divider" style="margin: 20px 0; display: flex; align-items: center;">
      <hr style="flex: 1; border: none; height: 1px; background: #ccc;">
      <span style="margin: 0 10px; color: #f7f9fd;">Or Login with</span>
      <hr style="flex: 1; border: none; height: 1px; background: #ccc;">
    </div>

    <div class="social-icons" style="display: flex; justify-content: center;">
    
    </div>

    <div class="links" style="margin-top: 20px;">
      <p class="register-text">Don’t have an account? <a href="signup.php">Register Now</a></p>
    </div>
  </form>
</div>

<footer>
  <p>&copy; 2025 All rights reserved to Digital Code Hub.</p>
</footer>

<script>
function togglePassword() {
  const input = document.getElementById("password");
  const icon = document.querySelector(".toggle-password");

  if (input.type === "password") {
    input.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
  } else {
    input.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
  }
}
</script>

</body>
</html>

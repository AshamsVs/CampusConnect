<?php
session_start();

// Redirect to dashboard if already logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admindashboard.php");
    exit;
}

// DB connection
$host = "localhost";
$dbname = "campusconnect";  // your DB name
$username = "root";
$password = ""; // update if your root user has a password

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Login logic
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $admin_username = $_POST['admin_username'] ?? '';
    $admin_password = $_POST['admin_password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $admin_username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        
        // Use password_verify if you stored hashed password
        if (password_verify($admin_password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['username'];
            header("Location: admindashboard.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Invalid username or password.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login</title>
  <link rel="stylesheet" href="css/admin_login.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body>
  <div class="bg-animation"></div>

  <div class="login-box">
    <h2>Admin Login</h2>
    <?php if ($error): ?>
      <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
      <label for="admin_username"><i class="fas fa-user"></i> Username</label>
      <input type="text" name="admin_username" id="admin_username" placeholder="Enter admin username" required />

      <label for="admin_password"><i class="fas fa-lock"></i> Password</label>
      <input type="password" name="admin_password" id="admin_password" placeholder="Enter password" required />

      <button type="submit" name="admin_login" class="Upload-btn">
        <i class="fas fa-sign-in-alt"></i> Login
      </button>

      <a href="login.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to User Login</a>
    </form>
  </div>
</body>
</html>


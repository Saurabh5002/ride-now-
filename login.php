<?php
// Start session
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "ridenow");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

// When user submits form
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['user'] = $email;
        header("Location: dashboard.php"); // redirect after login
        exit();
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | RideNow</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .login-bg {
      background: url('assets/images/background.jpg') no-repeat center center/cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
    }

    .login-bg::after {
      content: '';
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.6);
      z-index: 1;
    }

    .login-container {
      position: relative;
      z-index: 2;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(12px);
      padding: 40px;
      border-radius: 15px;
      width: 350px;
      text-align: center;
      box-shadow: 0 0 20px rgba(0,0,0,0.4);
    }

    .login-container h2 {
      color: #ffc107;
      font-weight: bold;
    }

    .form-control {
      border-radius: 25px;
      border: none;
      padding: 12px;
      margin-top: 15px;
    }

    .btn-login {
      border-radius: 25px;
      padding: 12px;
      font-weight: bold;
      background: linear-gradient(90deg, #ffcc00, #ff9900);
      border: none;
      color: #000;
      transition: all 0.3s ease;
      width: 100%;
    }

    .btn-login:hover {
      transform: scale(1.05);
      box-shadow: 0 0 15px rgba(255, 204, 0, 0.8);
    }

    .error-msg {
      color: #ff4444;
      font-size: 14px;
      margin-top: 10px;
    }

    a {
      color: #fff;
    }

    a:hover {
      color: #ffc107;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark p-3 shadow">
  <div class="container">
    <a href="index.php" class="navbar-brand fw-bold text-warning">🚖 RideNow</a>
  </div>
</nav>

<div class="login-bg">
  <div class="login-container">
    <h2>Login to RideNow</h2>
    <p class="text-white">Welcome back! Please login to continue.</p>

    <form method="POST" action="">
      <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
      <input type="password" name="password" class="form-control" placeholder="Enter Password" required>

      <button type="submit" name="login" class="btn-login mt-4">Login</button>
    </form>

    <?php if ($error) { echo "<p class='error-msg'>$error</p>"; } ?>

    <p class="mt-3 text-white">Don’t have an account? <a href="register.php">Register Here</a></p>
  </div>
</div>

</body>
</html>

<?php
// Start session
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "ridenow");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// When register button is clicked
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    if ($conn->query($sql) === TRUE) {
        $message = "✅ Registration Successful! Please Login.";
    } else {
        $message = "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | RideNow</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Poppins', sans-serif;
      background: url('assets/images/bg-ride.jpg') no-repeat center center/cover;
      height: 100vh;
      overflow: hidden;
    }

    .overlay {
      background: rgba(0, 0, 0, 0.6);
      position: absolute;
      width: 100%;
      height: 100%;
      z-index: 1;
    }

    .register-box {
      position: relative;
      z-index: 2;
      max-width: 450px;
      margin: 5% auto;
      padding: 40px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      backdrop-filter: blur(15px);
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.5);
      color: #fff;
      text-align: center;
    }

    .register-box h2 {
      color: #ffc107;
      font-weight: bold;
      margin-bottom: 20px;
    }

    .form-control {
      background: rgba(255, 255, 255, 0.2);
      border: none;
      color: white;
      border-radius: 25px;
      padding: 12px;
      margin-bottom: 20px;
      text-align: center;
    }

    .form-control::placeholder {
      color: #ddd;
    }

    .btn-register {
      width: 100%;
      background: linear-gradient(90deg, #ffcc00, #ff8800);
      border: none;
      border-radius: 25px;
      padding: 12px;
      font-weight: bold;
      color: #000;
      transition: all 0.3s ease;
    }

    .btn-register:hover {
      transform: scale(1.05);
      box-shadow: 0 0 20px rgba(255, 204, 0, 0.8);
    }

    .success-msg {
      color: #00ff99;
      font-size: 15px;
    }

    .error-msg {
      color: #ff6666;
      font-size: 15px;
    }

    .navbar {
      position: absolute;
      width: 100%;
      z-index: 3;
      background: rgba(0, 0, 0, 0.8);
    }

    a {
      color: #ffc107;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-dark p-3 shadow">
  <div class="container d-flex justify-content-between">
    <a href="index.php" class="navbar-brand fw-bold text-warning">🚖 RideNow</a>
    <div>
      <a href="index.php" class="btn btn-sm btn-outline-warning">Home</a>
      <a href="login.php" class="btn btn-sm btn-outline-light">Login</a>
    </div>
  </div>
</nav>

<div class="overlay"></div>

<div class="register-box">
  <h2>Register to RideNow</h2>
  <p>Join us and start your ride journey!</p>

  <form method="POST">
    <input type="text" name="name" class="form-control" placeholder="Full Name" required>
    <input type="email" name="email" class="form-control" placeholder="Email Address" required>
    <input type="text" name="mobile" class="form-control" placeholder="Mobile Number (optional)">
    <input type="password" name="password" class="form-control" placeholder="Create Password" required>
    <button type="submit" name="register" class="btn-register">Register</button>
  </form>

  <?php if ($message) { echo "<p class='success-msg'>$message</p>"; } ?>

  <p class="mt-3">Already have an account? <a href="login.php">Login Here</a></p>
</div>

</body>
</html>

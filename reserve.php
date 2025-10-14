<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reserve a Ride | RideNow</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: url('assets/images/reserve-bg.jpg') no-repeat center center/cover;
      min-height: 100vh;
      margin: 0;
      color: #fff;
      overflow-x: hidden;
    }

    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.75);
      z-index: 1;
    }

    nav.navbar {
      position: fixed;
      width: 100%;
      z-index: 10;
      background: rgba(0, 0, 0, 0.85);
      backdrop-filter: blur(10px);
    }

    .navbar-brand {
      font-size: 28px;
      font-weight: 700;
      color: #ffc107 !important;
    }

    .content {
      position: relative;
      z-index: 2;
      margin-top: 100px;
    }

    .form-box {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 0 25px rgba(255, 193, 7, 0.4);
      color: #fff;
      transition: 0.3s;
    }

    .form-box:hover {
      transform: scale(1.02);
    }

    .btn-custom {
      background: linear-gradient(90deg, #ffcc00, #ff8800);
      border: none;
      color: #000;
      font-weight: bold;
      border-radius: 25px;
      padding: 10px 20px;
      transition: 0.3s;
    }

    .btn-custom:hover {
      box-shadow: 0 0 15px rgba(255, 200, 0, 0.9);
      transform: scale(1.05);
    }

    footer {
      position: fixed;
      bottom: 0;
      width: 100%;
      background: #000;
      color: #fff;
      text-align: center;
      padding: 10px 0;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark p-3">
  <div class="container">
    <a href="index.php" class="navbar-brand">🚖 RideNow</a>
    <div>
      <a href="index.php" class="btn btn-sm btn-outline-light me-2">Home</a>
      <a href="login.php" class="btn btn-sm btn-outline-warning me-2">Login</a>
      <a href="register.php" class="btn btn-sm btn-outline-light me-2">Register</a>
      <a href="book.php" class="btn btn-sm btn-outline-light me-2">Book Ride</a>
      <a href="carpool.php" class="btn btn-sm btn-outline-light">Carpool</a>
    </div>
  </div>
</nav>

<div class="overlay"></div>

<!-- Reserve Form -->
<div class="container content">
  <div class="form-box mx-auto col-md-8 col-lg-6">
    <h2 class="text-center text-warning mb-4 fw-bold">🕒 Reserve Your Ride</h2>

    <form method="POST" action="">
      <div class="row g-3">
        <div class="col-md-6">
          <input type="text" name="pickup" class="form-control" placeholder="Pickup Location" required>
        </div>
        <div class="col-md-6">
          <input type="text" name="drop" class="form-control" placeholder="Drop Location" required>
        </div>
        <div class="col-md-6">
          <input type="date" name="date" class="form-control" required>
        </div>
        <div class="col-md-6">
          <input type="time" name="time" class="form-control" required>
        </div>
        <div class="col-md-6">
          <select name="car_type" class="form-control" required>
            <option value="">Select Car Type</option>
            <option value="Mini">🚗 Mini</option>
            <option value="Sedan">🚘 Sedan</option>
            <option value="SUV">🚙 SUV</option>
            <option value="Luxury">🚖 Luxury</option>
          </select>
        </div>
        <div class="col-md-6">
          <input type="number" name="passengers" class="form-control" placeholder="No. of Passengers" min="1" max="6" required>
        </div>
      </div>

      <button type="submit" name="reserve" class="btn-custom mt-4 w-100">Reserve Ride</button>
    </form>

    <?php
      if (isset($_POST['reserve'])) {
        $pickup = $_POST['pickup'];
        $drop = $_POST['drop'];
        $date = $_POST['date'];
        $time = $_POST['time'];
        $car_type = $_POST['car_type'];
        $passengers = $_POST['passengers'];

        echo "<div class='alert alert-success mt-4 text-center'>
                ✅ Ride reserved successfully!<br>
                <b>From:</b> $pickup → <b>To:</b> $drop<br>
                <b>Date:</b> $date <b>Time:</b> $time<br>
                <b>Car:</b> $car_type | <b>Passengers:</b> $passengers
              </div>";
      }
    ?>
  </div>
</div>

<footer>
  <p>© 2025 RideNow — Plan Your Trip Smartly 🚗</p>
</footer>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book a Ride | RideNow</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: url('assets/images/book-bg.jpg') no-repeat center center/cover;
      height: 100vh;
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
      background: rgba(0, 0, 0, 0.8);
      backdrop-filter: blur(10px);
    }

    .navbar-brand {
      font-size: 28px;
      font-weight: 700;
      color: #ffc107 !important;
    }

    .booking-form {
      position: relative;
      z-index: 2;
      max-width: 500px;
      margin: 100px auto;
      background: rgba(255, 255, 255, 0.1);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 25px rgba(255, 193, 7, 0.5);
      backdrop-filter: blur(10px);
    }

    .booking-form h2 {
      text-align: center;
      color: #ffcc00;
      font-weight: bold;
      margin-bottom: 25px;
    }

    .form-control {
      border-radius: 10px;
      border: none;
      padding: 12px;
      background: rgba(255, 255, 255, 0.9);
    }

    .btn-custom {
      background: linear-gradient(90deg, #ffcc00, #ff8800);
      border: none;
      color: #000;
      font-weight: bold;
      padding: 12px;
      border-radius: 25px;
      width: 100%;
      transition: 0.3s;
    }

    .btn-custom:hover {
      transform: scale(1.05);
      box-shadow: 0 0 15px rgba(255, 200, 0, 0.9);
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
      <a href="carpool.php" class="btn btn-sm btn-outline-light me-2">Carpool</a>
      <a href="reserve.php" class="btn btn-sm btn-outline-light">Reserve</a>
    </div>
  </div>
</nav>

<div class="overlay"></div>

<!-- Booking Form -->
<div class="booking-form">
  <h2>Book Your Ride</h2>
  <form method="POST" action="">
    <div class="mb-3">
      <label>Pickup Location</label>
      <input type="text" name="pickup" class="form-control" placeholder="Enter pickup point" required>
    </div>

    <div class="mb-3">
      <label>Drop Location</label>
      <input type="text" name="drop" class="form-control" placeholder="Enter destination" required>
    </div>

    <div class="mb-3">
      <label>Date & Time</label>
      <input type="datetime-local" name="ride_time" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Car Type</label>
      <select name="car_type" class="form-control" required>
        <option value="">-- Select --</option>
        <option value="Sedan">Sedan</option>
        <option value="SUV">SUV</option>
        <option value="Luxury">Luxury</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Distance (in km)</label>
      <input type="number" name="distance" class="form-control" placeholder="e.g. 15" required>
    </div>

    <button type="submit" name="book" class="btn-custom mt-3">Confirm Booking</button>
  </form>

  <?php
  if (isset($_POST['book'])) {
    $pickup = $_POST['pickup'];
    $drop = $_POST['drop'];
    $ride_time = $_POST['ride_time'];
    $car_type = $_POST['car_type'];
    $distance = $_POST['distance'];

    // Simple fare logic
    $rate = 0;
    if ($car_type == "Sedan") $rate = 15;
    elseif ($car_type == "SUV") $rate = 20;
    elseif ($car_type == "Luxury") $rate = 30;

    $fare = $distance * $rate;

    echo "<div class='alert alert-success mt-4 text-center'>
            <h5>✅ Ride Confirmed!</h5>
            <p><b>From:</b> $pickup<br>
            <b>To:</b> $drop<br>
            <b>Car Type:</b> $car_type<br>
            <b>Distance:</b> $distance km<br>
            <b>Estimated Fare:</b> ₹$fare</p>
          </div>";
  }
  ?>
</div>

<footer>
  <p>© 2025 RideNow — Smart Booking, Smarter Rides</p>
</footer>

</body>
</html>

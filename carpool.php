<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Carpool | RideNow</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: url('assets/images/carpool-bg.jpg') no-repeat center center/cover;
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
      background: rgba(0, 0, 0, 0.7);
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

    .content {
      position: relative;
      z-index: 2;
      margin-top: 100px;
    }

    .card {
      background: rgba(255, 255, 255, 0.1);
      border: none;
      border-radius: 15px;
      box-shadow: 0 0 25px rgba(255, 193, 7, 0.4);
      color: #fff;
      transition: transform 0.3s;
    }

    .card:hover {
      transform: scale(1.05);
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

    .offer-form {
      background: rgba(255, 255, 255, 0.1);
      padding: 25px;
      border-radius: 15px;
      margin-top: 30px;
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
      <a href="reserve.php" class="btn btn-sm btn-outline-light">Reserve</a>
    </div>
  </div>
</nav>

<div class="overlay"></div>

<!-- Main Content -->
<div class="container content">
  <h2 class="text-center text-warning mb-4 fw-bold">🚗 Join or Offer a Carpool Ride</h2>

  <div class="row g-4">
    <?php
      // Example rides (in real project, fetch from database)
      $rides = [
        ["pickup" => "MG Road", "drop" => "Airport", "seats" => 2, "name" => "Rahul", "time" => "10:30 AM"],
        ["pickup" => "Baner", "drop" => "Kothrud", "seats" => 3, "name" => "Sneha", "time" => "2:00 PM"],
        ["pickup" => "Viman Nagar", "drop" => "Hinjewadi", "seats" => 1, "name" => "Amit", "time" => "5:30 PM"]
      ];

      foreach ($rides as $ride) {
        echo "
          <div class='col-md-4'>
            <div class='card p-3'>
              <h5><b>From:</b> {$ride['pickup']}</h5>
              <h5><b>To:</b> {$ride['drop']}</h5>
              <p><b>Driver:</b> {$ride['name']}</p>
              <p><b>Time:</b> {$ride['time']}</p>
              <p><b>Seats Left:</b> {$ride['seats']}</p>
              <button class='btn-custom'>Join Ride</button>
            </div>
          </div>
        ";
      }
    ?>
  </div>

  <!-- Offer Ride Form -->
  <div class="offer-form mt-5">
    <h4 class="text-warning mb-3">🧍 Offer a Ride</h4>
    <form method="POST" action="">
      <div class="row g-3">
        <div class="col-md-6">
          <input type="text" name="pickup" class="form-control" placeholder="Pickup Location" required>
        </div>
        <div class="col-md-6">
          <input type="text" name="drop" class="form-control" placeholder="Drop Location" required>
        </div>
        <div class="col-md-4">
          <input type="time" name="time" class="form-control" required>
        </div>
        <div class="col-md-4">
          <input type="number" name="seats" class="form-control" placeholder="Seats Available" required>
        </div>
        <div class="col-md-4">
          <input type="text" name="driver" class="form-control" placeholder="Your Name" required>
        </div>
      </div>
      <button type="submit" name="offer" class="btn-custom mt-4 w-100">Offer Ride</button>
    </form>

    <?php
      if (isset($_POST['offer'])) {
        $pickup = $_POST['pickup'];
        $drop = $_POST['drop'];
        $time = $_POST['time'];
        $seats = $_POST['seats'];
        $driver = $_POST['driver'];

        echo "<div class='alert alert-success mt-4 text-center'>
                ✅ Ride offered successfully by <b>$driver</b> from <b>$pickup</b> to <b>$drop</b> at <b>$time</b> with <b>$seats seats</b>.
              </div>";
      }
    ?>
  </div>
</div>

<footer>
  <p>© 2025 RideNow — Smarter Rides, Greener City 🌱</p>
</footer>

</body>
</html>

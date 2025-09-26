<?php include("backend/db.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>RideNow - Carpool</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">🚗 RideNow Carpool</a>
  </div>
</nav>

<div class="container mt-5">
  <h2 class="text-center fw-bold mb-4">Join a Carpool</h2>
  
  <form method="POST" class="card p-4 shadow">
    <div class="mb-3">
      <label>Pickup Location</label>
      <input type="text" name="pickup" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Drop Location</label>
      <input type="text" name="dropoff" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Number of Seats</label>
      <select name="seats" class="form-control">
        <option value="1">1 Seat</option>
        <option value="2">2 Seats</option>
        <option value="3">3 Seats</option>
      </select>
    </div>
    <button type="submit" name="carpool" class="btn btn-success btn-custom">🚗 Find Carpool</button>
  </form>

  <?php
  if (isset($_POST['carpool'])) {
      $pickup = $_POST['pickup'];
      $dropoff = $_POST['dropoff'];
      $seats = $_POST['seats'];
      echo "<div class='alert alert-info mt-3'>Searching carpools from <b>$pickup</b> to <b>$dropoff</b> for <b>$seats</b> seat(s)...</div>";
  }
  ?>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>RideNow | Book Your Ride Instantly</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: url('assets/images/home-bg.jpg') no-repeat center center/cover;
      height: 100vh;
      color: white;
      overflow-x: hidden;
    }

    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.65);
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

    .hero {
      position: relative;
      z-index: 2;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      text-align: center;
    }

    .hero h1 {
      font-size: 50px;
      font-weight: 700;
      color: #ffcc00;
      text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
    }

    .hero p {
      font-size: 20px;
      margin-top: 15px;
      color: #f5f5f5;
    }

    .btn-custom {
      background: linear-gradient(90deg, #ffcc00, #ff8800);
      border: none;
      color: #000;
      font-weight: bold;
      padding: 12px 28px;
      border-radius: 25px;
      margin: 10px;
      transition: 0.3s;
      text-decoration: none;
      display: inline-block;
    }

    .btn-custom:hover {
      transform: scale(1.05);
      box-shadow: 0 0 15px rgba(255, 200, 0, 0.9);
    }

    .car-section {
      background: #f8f9fa;
      color: #000;
      text-align: center;
      padding: 60px 0;
    }

    .car-section h2 {
      color: #ff8800;
      font-weight: bold;
      margin-bottom: 40px;
    }

    .car-card {
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s;
      cursor: pointer;
      overflow: hidden;
    }

    .car-card:hover {
      transform: translateY(-5px);
    }

    .car-card img {
      width: 100%;
      border-radius: 15px 15px 0 0;
      height: 180px;
      object-fit: cover;
    }

    .car-card h5 {
      margin: 0;
      padding: 15px;
    }

    footer {
      background: #000;
      color: #fff;
      text-align: center;
      padding: 15px 0;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark p-3">
  <div class="container">
    <a href="index.php" class="navbar-brand">🚖 RideNow</a>
    <div>
      <a href="login.php" class="btn btn-sm btn-outline-warning me-2">Login</a>
      <a href="register.php" class="btn btn-sm btn-outline-light me-2">Register</a>
      <a href="book.php" class="btn btn-sm btn-outline-light me-2">Book Ride</a>
      <a href="carpool.php" class="btn btn-sm btn-outline-light me-2">Carpool</a>
      <a href="reserve.php" class="btn btn-sm btn-outline-light">Reserve Ride</a>
    </div>
  </div>
</nav>

<div class="overlay"></div>

<!-- Hero Section -->
<section class="hero">
  <h1>Welcome to RideNow</h1>
  <p>Book your ride in seconds — fast, reliable, and smart!</p>
  <div>
    <a href="book.php" class="btn btn-custom">🚗 Book a Ride</a>
    <a href="carpool.php" class="btn btn-custom">🤝 Join Carpool</a>
    <a href="reserve.php" class="btn btn-custom">🕒 Reserve Ride</a>
  </div>
</section>

<!-- Cars Section -->
<section class="car-section">
  <div class="container">
    <h2>Our Car Categories</h2>
    <div class="row justify-content-center">
      <div class="col-md-3 m-3 car-card" onclick="location.href='book.php'">
        <img src="assets/images/sedan.jpg" alt="Sedan">
        <h5>Sedan - Affordable Comfort</h5>
      </div>
      <div class="col-md-3 m-3 car-card" onclick="location.href='book.php'">
        <img src="assets/images/suv.jpg" alt="SUV">
        <h5>SUV - Family Rides</h5>
      </div>
      <div class="col-md-3 m-3 car-card" onclick="location.href='book.php'">
        <img src="assets/images/luxury.jpg" alt="Luxury">
        <h5>Luxury - Premium Experience</h5>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer>
  <p>© 2025 RideNow — Built with ❤️ by Students | Inspired by Ola & Uber</p>
</footer>

</body>
</html>

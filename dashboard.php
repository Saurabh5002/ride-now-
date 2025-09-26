<?php
session_start();
require_once 'db.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$uid = $_SESSION['user_id'];

// fetch rides
$stmt = $conn->prepare('
  SELECT r.id, r.pickup, r.dropoff, r.fare, r.status, r.ride_time, d.name AS driver_name, d.phone AS driver_phone
  FROM rides r
  LEFT JOIN drivers d ON r.driver_id = d.id
  WHERE r.user_id = ?
  ORDER BY r.ride_time DESC
');
$stmt->bind_param('i', $uid);
$stmt->execute();
$res = $stmt->get_result();
$rides = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Dashboard - RideNow</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h3>
    <div>
      <a href="book_ride.php" class="btn btn-primary">Book New Ride</a>
      <a href="logout.php" class="btn btn-outline-secondary">Logout</a>
    </div>
  </div>

  <h5>Your Rides</h5>
  <?php if (empty($rides)): ?>
    <p>No rides yet. <a href="book_ride.php">Book now</a>.</p>
  <?php else: ?>
    <div class="list-group">
      <?php foreach ($rides as $r): ?>
        <div class="list-group-item">
          <div class="d-flex justify-content-between">
            <div>
              <strong>Ride #<?php echo $r['id']; ?></strong> — <?php echo htmlspecialchars($r['status']); ?>
              <div><?php echo htmlspecialchars($r['pickup']); ?> → <?php echo htmlspecialchars($r['dropoff']); ?></div>
              <small class="text-muted">Time: <?php echo $r['ride_time']; ?></small>
            </div>
            <div class="text-end">
              <div>₹ <?php echo number_format((float)$r['fare'],2); ?></div>
              <?php if ($r['driver_name']): ?>
                <div class="small">Driver: <?php echo htmlspecialchars($r['driver_name']); ?> (<?php echo htmlspecialchars($r['driver_phone']); ?>)</div>
              <?php else: ?>
                <div class="small text-warning">Driver not yet assigned</div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
</body>
</html>

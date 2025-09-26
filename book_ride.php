<?php
session_start();
require_once 'db.php';

// require login
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$msg = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pickup  = trim($_POST['pickup'] ?? '');
    $dropoff = trim($_POST['dropoff'] ?? '');

    if ($pickup === '' || $dropoff === '') {
        $errors[] = 'Pickup and dropoff are required.';
    } else {
        // simple fare calc: base 30 + 10 per "leg" (no real distance)
        $fare = 30.00 + 10.00;

        // find an available driver
        $driver_id = null;
        $stmt = $conn->prepare("SELECT id FROM drivers WHERE status = 'available' LIMIT 1");
        $stmt->execute();
        $stmt->bind_result($found_driver);
        if ($stmt->fetch()) {
            $driver_id = $found_driver;
        }
        $stmt->close();

        // insert ride
        $ins = $conn->prepare('INSERT INTO rides (user_id, driver_id, pickup, dropoff, fare, status) VALUES (?, ?, ?, ?, ?, ?)');
        // allow null driver_id — bind as integer or null
        if ($driver_id === null) {
            $nullDriver = null;
            $ins->bind_param('iissds', $user_id, $nullDriver, $pickup, $dropoff, $fare, $status = 'booked');
        } else {
            $ins->bind_param('iissds', $user_id, $driver_id, $pickup, $dropoff, $fare, $status = 'booked');
        }
        if ($ins->execute()) {
            $ride_id = $ins->insert_id;
            $msg = 'Ride booked successfully. Ride ID: ' . $ride_id;
            // if driver assigned, mark driver busy
            if ($driver_id !== null) {
                $u = $conn->prepare('UPDATE drivers SET status = "busy" WHERE id = ?');
                $u->bind_param('i', $driver_id);
                $u->execute();
                $u->close();
                $msg .= " — Driver assigned (ID: $driver_id).";
            } else {
                $msg .= " — No driver currently available. We'll assign soon.";
            }
        } else {
            $errors[] = 'Could not create ride.';
        }
        $ins->close();
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Book Ride - RideNow</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container py-5">
  <h4>Book a Ride</h4>
  <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> — enter pickup & dropoff.</p>

  <?php if ($errors): ?>
    <div class="alert alert-danger"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
  <?php endif; ?>
  <?php if ($msg): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="mb-3">
      <label class="form-label">Pickup location</label>
      <input name="pickup" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Dropoff location</label>
      <input name="dropoff" class="form-control" required>
    </div>
    <button class="btn btn-primary">Confirm Booking</button>
  </form>
  <div class="mt-3">
    <a href="dashboard.php" class="btn btn-link">Go to Dashboard</a>
    <a href="index.php" class="btn btn-link">Home</a>
  </div>
</div>
</body>
</html>

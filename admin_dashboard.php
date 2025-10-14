<?php include 'db.php'; ?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin - RideNow</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<div style="padding:18px;">
  <h2>Admin — Demo</h2>
  <h3>Users</h3>
  <ul>
    <?php $u = $conn->query("SELECT id,name,email FROM users ORDER BY created_at DESC"); while($row = $u->fetch_assoc()) echo "<li>{$row['id']} - {$row['name']} ({$row['email']})</li>"; ?>
  </ul>
  <h3>Rides</h3>
  <ul>
    <?php $r = $conn->query("SELECT r.*, u.name FROM rides r LEFT JOIN users u ON r.user_id=u.id ORDER BY r.created_at DESC"); while($row = $r->fetch_assoc()) echo "<li>{$row['id']}: {$row['pickup']} → {$row['dropoff']} by {$row['name']} (₹{$row['fare']})</li>"; ?>
  </ul>
</div>
</body></html>

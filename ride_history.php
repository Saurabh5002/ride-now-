<?php
include 'db.php';
session_start();
if(empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$stmt = $conn->prepare("SELECT r.*, c.name as carname FROM rides r LEFT JOIN cars c ON r.car_id=c.id WHERE r.user_id=? ORDER BY r.created_at DESC");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute(); $res = $stmt->get_result();
?>
<!doctype html><html><head><meta charset="utf-8"><title>My Rides</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<?php include 'index.php'; ?>
<div style="padding:30px;">
  <div class="container-card">
    <h3>Your Rides</h3>
    <table style="width:100%;border-collapse:collapse">
      <thead><tr style="text-align:left"><th>Pickup</th><th>Drop</th><th>Car</th><th>Fare</th><th>Type</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        <?php while($r = $res->fetch_assoc()): ?>
          <tr style="border-bottom:1px solid #eee">
            <td><?=htmlspecialchars($r['pickup'])?></td>
            <td><?=htmlspecialchars($r['dropoff'])?></td>
            <td><?=htmlspecialchars($r['carname'])?></td>
            <td>₹<?=number_format($r['fare'],2)?></td>
            <td><?=htmlspecialchars($r['ride_type'])?></td>
            <td><?=htmlspecialchars($r['status'])?></td>
            <td><?=$r['created_at']?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</body></html>

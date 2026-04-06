<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'client') {
    header("Location: login.php"); exit;
}

$userName = $_SESSION['user']['username'];

$stmt = $conn->prepare("
    SELECT p.*, b.booking_time AS BOOKING_DATE
    FROM bookings b
    JOIN properties p ON b.property_id = p.id
    WHERE b.user_name = :userName
");
$stmt->bindParam(':userName', $userName);
$stmt->execute();
$bookings = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PropVault — My Bookings</title>
  <link rel="stylesheet" href="styles.css">
  <script>
    function toggleDetails(id) {
      var d = document.getElementById('details-' + id);
      var b = document.getElementById('btn-' + id);
      if (d.style.display === 'none' || d.style.display === '') {
        d.style.display = 'block';
        b.textContent = 'Show Less';
      } else {
        d.style.display = 'none';
        b.textContent = 'More Details';
      }
    }
  </script>
</head>
<body>

<nav>
  <a href="client.php" class="nav-logo">Prop<span>Vault</span></a>
  <div class="nav-links">
    <a href="client.php">Browse</a>
    <a href="queries.php">My Queries</a>
    <a href="book_appointments.php">Appointments</a>
    <a href="my_bookings.php" class="active">My Bookings</a>
    <a href="logout.php" class="nav-logout">Logout</a>
  </div>
</nav>

<div class="container">
  <h2>My Booked Properties</h2>

  <?php if (empty($bookings)): ?>
    <p style="text-align:center;color:#718096;padding:40px 0;font-size:16px;">
      You haven't booked any properties yet.<br>
      <a href="client.php">Browse available properties →</a>
    </p>
  <?php else: ?>
    <?php foreach ($bookings as $row): ?>
      <div class="property-card">
        <?php if ($row['image']): ?>
          <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['property_name']) ?>">
        <?php endif; ?>
        <div class="property-details-inner">
          <h3><?= htmlspecialchars($row['property_name']) ?></h3>
          <p><strong style="color:#c9a84c;">₹<?= number_format($row['property_price']) ?></strong></p>
          <p>📅 Booked on: <?= htmlspecialchars($row['BOOKING_DATE']) ?></p>
          <p>📍 <?= htmlspecialchars($row['address']) ?></p>
          <span class="badge badge-red">Sold</span>

          <div id="details-<?= $row['id'] ?>" class="more-details">
            <p><strong>Type:</strong> <?= htmlspecialchars($row['type']) ?></p>
            <p><strong>Furnished:</strong> <?= ucfirst($row['furnished_status']) ?></p>
            <p><strong>BHK:</strong> <?= $row['bhk'] ?></p>
            <p><strong>Bedrooms:</strong> <?= $row['bedrooms'] ?></p>
            <p><strong>Bathrooms:</strong> <?= $row['bathrooms'] ?></p>
            <p><strong>Balconies:</strong> <?= $row['balconies'] ?></p>
            <p><strong>Carpet Area:</strong> <?= $row['carpet_area'] ?> sq.ft.</p>
            <p><strong>Total Floors:</strong> <?= $row['total_floors'] ?></p>
            <p><strong>Property Age:</strong> <?= $row['property_age'] ?> year(s)</p>
            <p><strong>Deposit:</strong> ₹<?= number_format($row['deposit_amount']) ?></p>
            <p><strong>Offer Type:</strong> <?= ucfirst($row['offer_type']) ?></p>
            <p><strong>Builder:</strong> <?= htmlspecialchars($row['builder']) ?></p>
          </div>

          <button id="btn-<?= $row['id'] ?>" class="more-btn" onclick="toggleDetails(<?= $row['id'] ?>)">
            More Details
          </button>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

</body>
</html>

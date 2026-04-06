<?php
session_start();
include 'connect.php';

if (isset($_POST['h_search'])) {
    $bedrooms         = $_POST['h_rooms'] ?? 0;
    $min_budget       = $_POST['h_min']   ?? 0;
    $max_budget       = $_POST['h_max']   ?? PHP_INT_MAX;
    $builder_name     = trim($_POST['h_builder']        ?? '');
    $furnished_status = trim($_POST['furnished_status'] ?? '');
    $offer_type       = trim($_POST['offer_type']       ?? '');

    $sql    = "SELECT * FROM properties WHERE bedrooms >= ? AND property_price BETWEEN ? AND ? AND property_status = 'available'";
    $params = [$bedrooms, $min_budget, $max_budget];

    if (!empty($builder_name)) { $sql .= " AND builder LIKE ?"; $params[] = "%$builder_name%"; }
    if (!empty($furnished_status) && $furnished_status !== 'any') { $sql .= " AND furnished_status = ?"; $params[] = $furnished_status; }
    if (!empty($offer_type) && $offer_type !== 'any') { $sql .= " AND offer_type = ?"; $params[] = $offer_type; }

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $properties = $stmt->fetchAll();
} else {
    $properties = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PropVault — Search Results</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav>
  <a href="client.php" class="nav-logo">Prop<span>Vault</span></a>
  <div class="nav-links">
    <a href="client.php">Browse</a>
    <a href="queries.php">My Queries</a>
    <a href="book_appointments.php">Appointments</a>
    <a href="my_bookings.php">My Bookings</a>
    <a href="logout.php" class="nav-logout">Logout</a>
  </div>
</nav>

<div class="container">
  <h2>Search Results <span style="font-size:16px;font-weight:400;color:#718096;">(<?= count($properties) ?> found)</span></h2>

  <?php if (count($properties) > 0): ?>
    <div class="property-grid" style="padding:0;margin:0;">
      <?php foreach ($properties as $p): ?>
        <div class="property">
          <?php if ($p['image']): ?>
            <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['property_name']) ?>">
          <?php endif; ?>
          <div class="property-body">
            <h3><?= htmlspecialchars($p['property_name']) ?></h3>
            <div class="property-price">₹<?= number_format($p['property_price']) ?></div>
            <p>🛏 <?= $p['bedrooms'] ?> Bed &nbsp;·&nbsp; 🚿 <?= $p['bathrooms'] ?> Bath</p>
            <p>📐 <?= $p['carpet_area'] ?> sq.ft &nbsp;·&nbsp; <?= ucfirst($p['furnished_status']) ?></p>
            <a href="property_details.php?id=<?= $p['id'] ?>">View Details →</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p style="color:#718096;text-align:center;padding:40px 0;font-size:16px;">
      No properties found matching your criteria.
    </p>
  <?php endif; ?>

  <a href="client.php" style="display:inline-block;margin-top:24px;">← Back to All Properties</a>
</div>

</body>
</html>

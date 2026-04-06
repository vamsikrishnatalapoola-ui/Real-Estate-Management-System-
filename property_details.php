<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'client') {
    header('Location: index.php'); exit;
}

if (!isset($_GET['id'])) { die("Invalid property ID."); }

$propertyId = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->execute([$propertyId]);
$property = $stmt->fetch();

if (!$property) { die("Property not found."); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PropVault — <?= htmlspecialchars($property['property_name']) ?></title>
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
  <h2><?= htmlspecialchars($property['property_name']) ?></h2>

  <div class="property-details">
    <!-- Info -->
    <div class="property-info">
      <?php
        $rows = [
          ['Price',            '₹' . number_format($property['property_price']) . ($property['offer_type']==='rent' ? ' / month' : '')],
          ['Offer Type',       ucfirst($property['offer_type'])],
          ['Status',           ucfirst($property['property_status'])],
          ['Type',             $property['type']],
          ['Address',          $property['address']],
          ['BHK',              $property['bhk']],
          ['Bedrooms',         $property['bedrooms']],
          ['Bathrooms',        $property['bathrooms']],
          ['Balconies',        $property['balconies']],
          ['Carpet Area',      $property['carpet_area'] . ' sq.ft.'],
          ['Total Floors',     $property['total_floors']],
          ['Property Age',     $property['property_age'] . ' year(s)'],
          ['Furnished Status', ucfirst($property['furnished_status'])],
          ['Deposit Amount',   '₹' . number_format($property['deposit_amount'])],
          ['Builder',          $property['builder']],
        ];
        foreach ($rows as [$label, $value]):
      ?>
        <div class="detail-row">
          <span class="detail-label"><?= $label ?></span>
          <span class="detail-value"><?= htmlspecialchars($value) ?></span>
        </div>
      <?php endforeach; ?>

      <div style="margin-top:24px;">
        <?php if ($property['property_status'] === 'available'): ?>
          <form action="book_property.php" method="POST">
            <input type="hidden" name="property_id" value="<?= $property['id'] ?>">
            <button type="submit" name="action" value="book_now">Book This Property</button>
          </form>
        <?php else: ?>
          <span class="badge badge-red" style="font-size:14px;padding:8px 18px;">
            This property is <?= htmlspecialchars($property['property_status']) ?>
          </span>
        <?php endif; ?>
        <a href="client.php" style="margin-left:12px;">← Back</a>
      </div>
    </div>

    <!-- Image -->
    <div class="property-image">
      <?php if ($property['image']): ?>
        <img src="<?= htmlspecialchars($property['image']) ?>" alt="<?= htmlspecialchars($property['property_name']) ?>">
      <?php else: ?>
        <div style="background:#f0f0f0;border-radius:12px;height:300px;display:flex;align-items:center;justify-content:center;font-size:64px;">🏠</div>
      <?php endif; ?>
    </div>
  </div>
</div>

</body>
</html>

<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'client') {
    header('Location: index.php');
    exit;
}

$stmt = $conn->query("SELECT * FROM properties WHERE property_status != 'sold'");
$properties = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PropVault — Browse Properties</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<!-- Welcome Bar -->
<div class="welcome-message">
  <div>
    <h2>Welcome, <?= htmlspecialchars($_SESSION['user']['username']) ?>!</h2>
    <div class="welcome-sub">Browse and book your perfect property</div>
  </div>
  <div class="welcome-icon">🏡</div>
</div>

<!-- Navigation -->
<nav>
  <a href="client.php" class="nav-logo">Prop<span>Vault</span></a>
  <div class="nav-links">
    <a href="client.php" class="active">Browse</a>
    <a href="queries.php">My Queries</a>
    <a href="book_appointments.php">Appointments</a>
    <a href="my_bookings.php">My Bookings</a>
    <a href="logout.php" class="nav-logout">Logout</a>
  </div>
</nav>

<!-- Search -->
<div class="home">
  <div class="center">
    <h3>Find Your Perfect <span>Home</span></h3>
    <form action="search.php" method="post">
      <div class="flex">
        <div class="box">
          <p>Bedrooms <span>*</span></p>
          <select name="h_rooms" class="input" required>
            <option value="1">1 Bedroom</option>
            <option value="2">2 Bedrooms</option>
            <option value="3">3 Bedrooms</option>
            <option value="4">4 Bedrooms</option>
            <option value="5">5+ Bedrooms</option>
          </select>
        </div>
        <div class="box">
          <p>Min Budget <span>*</span></p>
          <select name="h_min" class="input" required>
            <option value="100000">1 Lac</option>
            <option value="500000">5 Lac</option>
            <option value="1000000">10 Lac</option>
            <option value="2000000">20 Lac</option>
            <option value="3000000">30 Lac</option>
            <option value="5000000">50 Lac</option>
            <option value="10000000">1 Cr</option>
          </select>
        </div>
        <div class="box">
          <p>Max Budget <span>*</span></p>
          <select name="h_max" class="input" required>
            <option value="2000000">20 Lac</option>
            <option value="3000000">30 Lac</option>
            <option value="5000000">50 Lac</option>
            <option value="10000000">1 Cr</option>
            <option value="20000000">2 Cr</option>
          </select>
        </div>
        <div class="box">
          <p>Builder</p>
          <select name="h_builder" class="input">
            <option value="">All Builders</option>
            <option value="Hirandheni">Hirandheni</option>
            <option value="Rtx">Rtx</option>
            <option value="Mercury">Mercury</option>
          </select>
        </div>
        <div class="box">
          <p>Furnished</p>
          <select name="furnished_status" class="input">
            <option value="any">Any</option>
            <option value="furnished">Furnished</option>
            <option value="semi-furnished">Semi-Furnished</option>
            <option value="unfurnished">Unfurnished</option>
          </select>
        </div>
        <div class="box">
          <p>Offer Type <span>*</span></p>
          <select name="offer_type" class="input">
            <option value="">Any</option>
            <option value="sale">Sale</option>
            <option value="rent">Rent</option>
            <option value="resale">Resale</option>
          </select>
        </div>
      </div>
      <input type="submit" value="Search Properties" name="h_search" class="btn">
    </form>
  </div>
</div>

<!-- Listings -->
<div class="property-grid">
  <?php foreach ($properties as $property): ?>
    <div class="property">
      <?php if ($property['image']): ?>
        <img src="<?= htmlspecialchars($property['image']) ?>" alt="<?= htmlspecialchars($property['property_name']) ?>">
      <?php endif; ?>
      <div class="property-body">
        <h3><?= htmlspecialchars($property['property_name']) ?></h3>
        <div class="property-price">
          ₹<?= number_format($property['property_price']) ?>
          <?= $property['offer_type'] === 'rent' ? '<small style="font-size:13px;color:#718096;">/mo</small>' : '' ?>
        </div>
        <p>🛏 <?= $property['bedrooms'] ?> Bed &nbsp;·&nbsp; 🚿 <?= $property['bathrooms'] ?> Bath</p>
        <p>📐 <?= $property['carpet_area'] ?> sq.ft &nbsp;·&nbsp; <?= ucfirst($property['furnished_status']) ?></p>
        <p>🏗 <?= htmlspecialchars($property['builder']) ?> &nbsp;·&nbsp; <?= ucfirst($property['offer_type']) ?></p>
        <a href="property_details.php?id=<?= $property['id'] ?>">View Details →</a>
      </div>
    </div>
  <?php endforeach; ?>
</div>

</body>
</html>

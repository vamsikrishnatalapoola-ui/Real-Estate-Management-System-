<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: index.php'); exit;
}

$message = '';

// Add Property
if (isset($_POST['add_property'])) {
    $fields = [
        'property_name'    => $_POST['property_name'],
        'property_price'   => $_POST['property_price'],
        'address'          => $_POST['address'],
        'type'             => $_POST['type'],
        'furnished_status' => $_POST['furnished_status'],
        'bedrooms'         => $_POST['bedrooms'],
        'balconies'        => $_POST['balconies'],
        'property_age'     => $_POST['property_age'],
        'deposit_amount'   => $_POST['deposit_amount'],
        'offer_type'       => $_POST['offer_type'],
        'property_status'  => $_POST['property_status'],
        'bhk'              => $_POST['bhk'],
        'bathrooms'        => $_POST['bathrooms'],
        'carpet_area'      => $_POST['carpet_area'],
        'total_floors'     => $_POST['total_floors'],
        'builder'          => $_POST['builder'],
        'image'            => $_POST['image'],
    ];
    $stmt = $conn->prepare("INSERT INTO properties
        (property_name,property_price,address,type,furnished_status,bedrooms,balconies,
         property_age,deposit_amount,offer_type,property_status,bhk,bathrooms,
         carpet_area,total_floors,builder,image)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute(array_values($fields));
    $message = "success|Property added successfully!";
}

// Delete Property
if (isset($_POST['delete_property'])) {
    $pid = intval($_POST['property_id']);
    $conn->prepare("DELETE FROM bookings WHERE property_id = ?")->execute([$pid]);
    $conn->prepare("DELETE FROM properties WHERE id = ?")->execute([$pid]);
    $message = "success|Property deleted successfully.";
}

// Update Property
if (isset($_POST['update_property'])) {
    $pid = intval($_POST['property_id']);
    $stmt = $conn->prepare("UPDATE properties SET property_name=?,property_price=?,address=?,type=?,furnished_status=?,bedrooms=?,balconies=?,property_age=?,deposit_amount=?,offer_type=?,property_status=?,bhk=?,bathrooms=?,carpet_area=?,total_floors=?,builder=?,image=? WHERE id=?");
    $stmt->execute([
        $_POST['property_name'],$_POST['property_price'],$_POST['address'],$_POST['type'],
        $_POST['furnished_status'],$_POST['bedrooms'],$_POST['balconies'],$_POST['property_age'],
        $_POST['deposit_amount'],$_POST['offer_type'],$_POST['property_status'],$_POST['bhk'],
        $_POST['bathrooms'],$_POST['carpet_area'],$_POST['total_floors'],$_POST['builder'],
        $_POST['image'],$pid
    ]);
    $message = "success|Property updated successfully!";
}

// Fetch data
$properties   = $conn->query("SELECT id, property_name, property_price, property_status, offer_type, type FROM properties")->fetchAll();
$totalProps   = count($properties);
$available    = count(array_filter($properties, fn($p) => $p['property_status'] === 'available'));
$totalBookings = $conn->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$pendingQ     = $conn->query("SELECT COUNT(*) FROM property_queries WHERE response IS NULL")->fetchColumn();

$recentBookings = $conn->query("
    SELECT b.id, b.user_name, b.user_phone, b.email, p.property_name, b.booking_time
    FROM bookings b JOIN properties p ON b.property_id = p.id
    ORDER BY b.booking_time DESC LIMIT 8
")->fetchAll();

$recentQueries = $conn->query("
    SELECT pq.query, p.property_name, u.username, pq.created_at
    FROM property_queries pq
    JOIN properties p ON pq.property_id = p.id
    JOIN users u ON pq.user_id = u.id
    ORDER BY pq.created_at DESC LIMIT 8
")->fetchAll();

// Fetch for modify form
$modifyProp = null;
if (isset($_GET['modify_property'])) {
    $stmt = $conn->prepare("SELECT * FROM properties WHERE id = ?");
    $stmt->execute([intval($_GET['property_id'])]);
    $modifyProp = $stmt->fetch();
}
$msgParts = $message ? explode('|', $message, 2) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PropVault — Admin Dashboard</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<!-- Welcome -->
<div class="welcome-message">
  <div>
    <h2>Welcome, <?= htmlspecialchars($_SESSION['user']['username']) ?>!</h2>
    <div class="welcome-sub">Admin Dashboard — Manage your property portfolio</div>
  </div>
  <div class="welcome-icon">📊</div>
</div>

<!-- Nav -->
<nav>
  <a href="admin.php" class="nav-logo">Prop<span>Vault</span></a>
  <div class="nav-links">
    <a href="admin.php" class="active">Dashboard</a>
    <a href="customers.php">Customers</a>
    <a href="appointments.php">Appointments</a>
    <a href="admin_queries.php">Queries</a>
    <a href="manage_users.php">Users</a>
    <a href="logout.php" class="nav-logout">Logout</a>
  </div>
</nav>

<!-- Stats -->
<div class="stats-row">
  <div class="stat-card"><div class="stat-val"><?= $totalProps ?></div><div class="stat-lbl">Total Properties</div></div>
  <div class="stat-card"><div class="stat-val"><?= $available ?></div><div class="stat-lbl">Available</div></div>
  <div class="stat-card"><div class="stat-val"><?= $totalBookings ?></div><div class="stat-lbl">Total Bookings</div></div>
  <div class="stat-card"><div class="stat-val"><?= $pendingQ ?></div><div class="stat-lbl">Pending Queries</div></div>
</div>

<!-- Add Property -->
<div class="container">
  <h2>Add New Property</h2>

  <?php if ($msgParts): ?>
    <p class="<?= $msgParts[0] ?>"><?= htmlspecialchars($msgParts[1]) ?></p>
  <?php endif; ?>

  <form method="POST">
    <div class="form-grid">
      <div class="form-column">
        <label>Property Name</label>
        <input type="text" name="property_name" placeholder="e.g. Sunrise Residency" required>
        <label>Property Price (₹)</label>
        <input type="number" step="0.01" name="property_price" placeholder="e.g. 5000000" required>
        <label>Address</label>
        <input type="text" name="address" placeholder="Full address" required>
        <label>Type</label>
        <input type="text" name="type" placeholder="e.g. Flat, Villa, House" required>
        <label>Furnished Status</label>
        <select name="furnished_status" required>
          <option value="furnished">Furnished</option>
          <option value="semi-furnished">Semi-Furnished</option>
          <option value="unfurnished">Unfurnished</option>
        </select>
        <label>Bedrooms</label>
        <input type="number" name="bedrooms" placeholder="3" required>
        <label>Balconies</label>
        <input type="number" name="balconies" placeholder="1" required>
        <label>Property Age (years)</label>
        <input type="number" name="property_age" placeholder="0" required>
      </div>
      <div class="form-column">
        <label>Deposit Amount (₹)</label>
        <input type="number" step="0.01" name="deposit_amount" placeholder="100000">
        <label>Offer Type</label>
        <select name="offer_type" required>
          <option value="sale">Sale</option>
          <option value="rent">Rent</option>
          <option value="resale">Resale</option>
        </select>
        <label>Property Status</label>
        <select name="property_status" required>
          <option value="available">Available</option>
          <option value="sold">Sold</option>
          <option value="rented">Rented</option>
        </select>
        <label>BHK</label>
        <input type="number" name="bhk" placeholder="2" required>
        <label>Bathrooms</label>
        <input type="number" name="bathrooms" placeholder="2" required>
        <label>Carpet Area (sq.ft.)</label>
        <input type="number" step="0.01" name="carpet_area" placeholder="850" required>
        <label>Total Floors</label>
        <input type="number" name="total_floors" placeholder="10" required>
        <label>Builder Name</label>
        <input type="text" name="builder" placeholder="Builder name" required>
      </div>
    </div>
    <label>Image URL</label>
    <input type="text" name="image" placeholder="https://example.com/image.jpg">
    <button type="submit" name="add_property">Add Property</button>
  </form>
</div>

<!-- Manage Properties -->
<div class="container">
  <h2>Manage Properties</h2>
  <?php if ($properties): ?>
    <table>
      <thead>
        <tr><th>Property Name</th><th>Price</th><th>Type</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($properties as $p): ?>
          <tr>
            <td><strong><?= htmlspecialchars($p['property_name']) ?></strong></td>
            <td>₹<?= number_format($p['property_price']) ?></td>
            <td><?= htmlspecialchars($p['type']) ?></td>
            <td>
              <span class="badge <?= $p['property_status']==='available'?'badge-green':($p['property_status']==='sold'?'badge-red':'badge-gold') ?>">
                <?= ucfirst($p['property_status']) ?>
              </span>
            </td>
            <td>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="property_id" value="<?= $p['id'] ?>">
                <button type="submit" name="delete_property" onclick="return confirm('Delete this property?');">Delete</button>
              </form>
              <form method="GET" style="display:inline;">
                <input type="hidden" name="property_id" value="<?= $p['id'] ?>">
                <button type="submit" name="modify_property">Modify</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p style="color:#718096;">No properties found.</p>
  <?php endif; ?>

  <!-- Modify Form -->
  <?php if ($modifyProp): ?>
    <h3>Modify Property: <?= htmlspecialchars($modifyProp['property_name']) ?></h3>
    <form method="POST">
      <input type="hidden" name="property_id" value="<?= $modifyProp['id'] ?>">
      <div class="form-grid">
        <div class="form-column">
          <label>Property Name</label>
          <input type="text" name="property_name" value="<?= htmlspecialchars($modifyProp['property_name']) ?>" required>
          <label>Property Price</label>
          <input type="number" name="property_price" value="<?= $modifyProp['property_price'] ?>" required>
          <label>Address</label>
          <input type="text" name="address" value="<?= htmlspecialchars($modifyProp['address']) ?>" required>
          <label>Type</label>
          <input type="text" name="type" value="<?= htmlspecialchars($modifyProp['type']) ?>" required>
          <label>Furnished Status</label>
          <select name="furnished_status">
            <?php foreach (['furnished','semi-furnished','unfurnished'] as $opt): ?>
              <option value="<?= $opt ?>" <?= $modifyProp['furnished_status']===$opt?'selected':'' ?>><?= ucfirst($opt) ?></option>
            <?php endforeach; ?>
          </select>
          <label>Bedrooms</label><input type="number" name="bedrooms" value="<?= $modifyProp['bedrooms'] ?>">
          <label>Balconies</label><input type="number" name="balconies" value="<?= $modifyProp['balconies'] ?>">
          <label>Property Age</label><input type="number" name="property_age" value="<?= $modifyProp['property_age'] ?>">
        </div>
        <div class="form-column">
          <label>Deposit Amount</label><input type="number" step="0.01" name="deposit_amount" value="<?= $modifyProp['deposit_amount'] ?>">
          <label>Offer Type</label>
          <select name="offer_type">
            <?php foreach (['sale','rent','resale'] as $opt): ?>
              <option value="<?= $opt ?>" <?= $modifyProp['offer_type']===$opt?'selected':'' ?>><?= ucfirst($opt) ?></option>
            <?php endforeach; ?>
          </select>
          <label>Property Status</label>
          <select name="property_status">
            <?php foreach (['available','sold','rented'] as $opt): ?>
              <option value="<?= $opt ?>" <?= $modifyProp['property_status']===$opt?'selected':'' ?>><?= ucfirst($opt) ?></option>
            <?php endforeach; ?>
          </select>
          <label>BHK</label><input type="number" name="bhk" value="<?= $modifyProp['bhk'] ?>">
          <label>Bathrooms</label><input type="number" name="bathrooms" value="<?= $modifyProp['bathrooms'] ?>">
          <label>Carpet Area</label><input type="number" step="0.01" name="carpet_area" value="<?= $modifyProp['carpet_area'] ?>">
          <label>Total Floors</label><input type="number" name="total_floors" value="<?= $modifyProp['total_floors'] ?>">
          <label>Builder</label><input type="text" name="builder" value="<?= htmlspecialchars($modifyProp['builder']) ?>">
        </div>
      </div>
      <label>Image URL</label>
      <input type="text" name="image" value="<?= htmlspecialchars($modifyProp['image']) ?>">
      <button type="submit" name="update_property">Update Property</button>
    </form>
  <?php endif; ?>
</div>

<!-- Recent Bookings -->
<div class="container">
  <h2>Recent Bookings</h2>
  <?php if ($recentBookings): ?>
    <table>
      <thead><tr><th>Property</th><th>Client</th><th>Phone</th><th>Email</th><th>Booking Time</th></tr></thead>
      <tbody>
        <?php foreach ($recentBookings as $b): ?>
          <tr>
            <td><?= htmlspecialchars($b['property_name']) ?></td>
            <td><?= htmlspecialchars($b['user_name']) ?></td>
            <td><?= htmlspecialchars($b['user_phone']) ?></td>
            <td><?= htmlspecialchars($b['email'] ?? 'N/A') ?></td>
            <td style="font-size:12px;color:#718096;"><?= htmlspecialchars($b['booking_time']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p style="color:#718096;">No bookings yet.</p>
  <?php endif; ?>
</div>

<!-- Recent Queries -->
<div class="container">
  <h2>Recent Queries</h2>
  <?php if ($recentQueries): ?>
    <table>
      <thead><tr><th>Property</th><th>User</th><th>Query</th><th>Date</th></tr></thead>
      <tbody>
        <?php foreach ($recentQueries as $q): ?>
          <tr>
            <td><?= htmlspecialchars($q['property_name']) ?></td>
            <td><?= htmlspecialchars($q['username']) ?></td>
            <td><?= htmlspecialchars($q['query']) ?></td>
            <td style="font-size:12px;color:#718096;"><?= htmlspecialchars($q['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p style="color:#718096;">No queries yet.</p>
  <?php endif; ?>
</div>

</body>
</html>

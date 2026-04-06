<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'client') {
    header('Location: index.php'); exit;
}

$message = "";
$showBookingForm = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $property_id = intval($_POST['property_id']);
    $action      = $_POST['action'];

    if ($action === 'book_now' || $action === 'book_appointment') {
        $updateStmt = $conn->prepare("UPDATE properties SET booked = TRUE WHERE id = ?");
        $updateStmt->execute([$property_id]);
        $message = $action === 'book_now'
            ? "Property reserved! Please complete your booking below."
            : "Appointment booked successfully!";
        $showBookingForm = true;
    }

    if ($action === 'send_query') {
        $query = trim($_POST['query'] ?? '');
        if (!empty($query)) {
            $stmt = $conn->prepare("INSERT INTO property_queries (property_id, user_id, query) VALUES (?, ?, ?)");
            $stmt->execute([$property_id, $_SESSION['user']['id'], $query]);
            $message = "Your query has been sent to the admin!";
        } else {
            $message = "Please enter a query before submitting.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PropVault — Book Property</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav>
  <a href="client.php" class="nav-logo">Prop<span>Vault</span></a>
  <div class="nav-links">
    <a href="client.php">Browse</a>
    <a href="logout.php" class="nav-logout">Logout</a>
  </div>
</nav>

<div class="container">
  <?php if ($message): ?>
    <p class="<?= str_contains($message,'query') ? 'success' : 'success' ?>"><?= htmlspecialchars($message) ?></p>
  <?php endif; ?>

  <?php if ($showBookingForm): ?>
    <h2>Complete Your Booking</h2>
    <form method="POST" action="save_booking.php">
      <input type="hidden" name="property_id" value="<?= intval($_POST['property_id']) ?>">
      <label>Your Full Name</label>
      <input type="text" name="user_name" placeholder="Enter your full name" required>
      <label>Phone Number</label>
      <input type="text" name="user_phone" placeholder="Enter your phone number" required>
      <label>Email Address</label>
      <input type="email" name="user_email" placeholder="Enter your email" required>
      <button type="submit">Confirm Booking</button>
    </form>
  <?php else: ?>
    <a href="client.php">← Back to Properties</a>
  <?php endif; ?>
</div>

</body>
</html>

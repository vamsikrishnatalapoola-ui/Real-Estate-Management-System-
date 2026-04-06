<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'client') {
    header('Location: index.php'); exit;
}

$message = '';

if (isset($_POST['book_appointment'])) {
    $appointment_id = intval($_POST['appointment_id']);
    $name  = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    $stmt = $conn->prepare("SELECT * FROM appointments WHERE id = ?");
    $stmt->execute([$appointment_id]);
    $appointment = $stmt->fetch();

    if ($appointment && $appointment['available_slots'] > 0) {
        $users   = json_decode($appointment['booked_users'], true) ?: [];
        $users[] = ['name' => $name, 'phone' => $phone];
        $new_slots = $appointment['available_slots'] - 1;

        $stmt = $conn->prepare("UPDATE appointments SET booked_users = ?, available_slots = ? WHERE id = ?");
        $stmt->execute([json_encode($users), $new_slots, $appointment_id]);
        $message = "success|Appointment booked successfully!";
    } else {
        $message = "error|Slot is no longer available.";
    }
}

$stmt = $conn->query("SELECT * FROM appointments WHERE available_slots > 0 ORDER BY slot_start ASC");
$appointments = $stmt->fetchAll();
$msgParts = $message ? explode('|', $message, 2) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PropVault — Book Appointment</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav>
  <a href="client.php" class="nav-logo">Prop<span>Vault</span></a>
  <div class="nav-links">
    <a href="client.php">Browse</a>
    <a href="queries.php">My Queries</a>
    <a href="book_appointments.php" class="active">Appointments</a>
    <a href="my_bookings.php">My Bookings</a>
    <a href="logout.php" class="nav-logout">Logout</a>
  </div>
</nav>

<div class="container">
  <h2>Book an Appointment</h2>

  <?php if ($msgParts): ?>
    <p class="<?= $msgParts[0] ?>"><?= htmlspecialchars($msgParts[1]) ?></p>
  <?php endif; ?>

  <?php if ($appointments): ?>
    <table>
      <thead>
        <tr>
          <th>Slot Start</th>
          <th>Slot End</th>
          <th>Available Slots</th>
          <th>Book</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($appointments as $appt): ?>
          <tr>
            <td><?= htmlspecialchars($appt['slot_start']) ?></td>
            <td><?= htmlspecialchars($appt['slot_end']) ?></td>
            <td><span class="badge badge-green"><?= $appt['available_slots'] ?></span></td>
            <td>
              <form method="POST" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                <input type="hidden" name="appointment_id" value="<?= $appt['id'] ?>">
                <input type="text" name="name"  placeholder="Your name"  required style="width:130px;margin:0;">
                <input type="text" name="phone" placeholder="Phone"      required style="width:120px;margin:0;">
                <button type="submit" name="book_appointment" style="margin:0;padding:8px 16px;">Book</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p style="color:#718096;text-align:center;padding:40px 0;">No available appointment slots at the moment.</p>
  <?php endif; ?>
</div>

</body>
</html>

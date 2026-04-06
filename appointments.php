<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: index.php'); exit;
}

$message = '';

if (isset($_POST['add_slot'])) {
    $slot_start      = $_POST['slot_start'];
    $slot_end        = $_POST['slot_end'];
    $available_slots = intval($_POST['available_slots']);
    $stmt = $conn->prepare("INSERT INTO appointments (slot_start, slot_end, available_slots) VALUES (?, ?, ?)");
    $stmt->execute([$slot_start, $slot_end, $available_slots]);
    $message = "success|Appointment slot added successfully!";
}

if (isset($_POST['delete_appointment'])) {
    $stmt = $conn->prepare("DELETE FROM appointments WHERE id = ?");
    $stmt->execute([intval($_POST['appointment_id'])]);
    $message = "success|Appointment slot deleted.";
}

$appointments = $conn->query("SELECT * FROM appointments ORDER BY slot_start ASC")->fetchAll();
$msgParts = $message ? explode('|', $message, 2) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PropVault — Appointments</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav>
  <a href="admin.php" class="nav-logo">Prop<span>Vault</span></a>
  <div class="nav-links">
    <a href="admin.php">Dashboard</a>
    <a href="customers.php">Customers</a>
    <a href="appointments.php" class="active">Appointments</a>
    <a href="admin_queries.php">Queries</a>
    <a href="manage_users.php">Users</a>
    <a href="logout.php" class="nav-logout">Logout</a>
  </div>
</nav>

<div class="container">
  <h2>Add Appointment Slot</h2>

  <?php if ($msgParts): ?>
    <p class="<?= $msgParts[0] ?>"><?= htmlspecialchars($msgParts[1]) ?></p>
  <?php endif; ?>

  <form method="POST">
    <div class="form-grid">
      <div class="form-column">
        <label>Slot Start</label>
        <input type="datetime-local" name="slot_start" required>
      </div>
      <div class="form-column">
        <label>Slot End</label>
        <input type="datetime-local" name="slot_end" required>
      </div>
    </div>
    <label>Available Slots</label>
    <input type="number" name="available_slots" placeholder="Number of slots" min="1" required>
    <button type="submit" name="add_slot">Add Slot</button>
  </form>
</div>

<div class="container">
  <h2>Existing Appointment Slots</h2>

  <?php if (empty($appointments)): ?>
    <p style="color:#718096;text-align:center;padding:30px 0;">No appointment slots added yet.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Slot Start</th>
          <th>Slot End</th>
          <th>Available Slots</th>
          <th>Booked Users</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($appointments as $appt): ?>
          <tr>
            <td><?= htmlspecialchars($appt['slot_start']) ?></td>
            <td><?= htmlspecialchars($appt['slot_end']) ?></td>
            <td>
              <span class="badge <?= $appt['available_slots'] > 0 ? 'badge-green' : 'badge-red' ?>">
                <?= $appt['available_slots'] ?>
              </span>
            </td>
            <td style="font-size:13px;">
              <?php
              $users = json_decode($appt['booked_users'], true);
              if ($users) {
                  foreach ($users as $u) {
                      echo htmlspecialchars($u['name']) . ' <span style="color:#718096;">(' . htmlspecialchars($u['phone']) . ')</span><br>';
                  }
              } else {
                  echo '<span style="color:#718096;">No bookings yet</span>';
              }
              ?>
            </td>
            <td>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="appointment_id" value="<?= $appt['id'] ?>">
                <button type="submit" name="delete_appointment" onclick="return confirm('Delete this slot?');">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

</body>
</html>

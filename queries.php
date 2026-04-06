<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }

$user_id = $_SESSION['user']['id'];
$message = '';

$userStmt = $conn->prepare("SELECT COALESCE(phone,'') AS phone FROM users WHERE id = ?");
$userStmt->execute([$user_id]);
$user = $userStmt->fetch();
$phone_number = $user['phone'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_query'])) {
    $property_id  = (int)$_POST['property_id'];
    $query_text   = trim($_POST['query']);
    $phone_number = trim($_POST['phone_number']);

    if (!empty($query_text) && $property_id > 0) {
        $check = $conn->prepare("SELECT COUNT(*) FROM properties WHERE id = ?");
        $check->execute([$property_id]);
        if ($check->fetchColumn() > 0) {
            $stmt = $conn->prepare("INSERT INTO property_queries (property_id, user_id, query, phone_number) VALUES (?,?,?,?)");
            $stmt->execute([$property_id, $user_id, $query_text, $phone_number]);
            $message = "success|Your query has been submitted successfully!";
        } else {
            $message = "error|Invalid property selected.";
        }
    } else {
        $message = "error|Please fill all required fields.";
    }
}

$queriesStmt = $conn->prepare("
    SELECT pq.query, pq.response, pq.phone_number, pq.created_at, p.property_name
    FROM property_queries pq
    JOIN properties p ON pq.property_id = p.id
    WHERE pq.user_id = ?
    ORDER BY pq.created_at DESC
");
$queriesStmt->execute([$user_id]);
$queries = $queriesStmt->fetchAll();

$propertiesStmt = $conn->query("SELECT id, property_name FROM properties");
$properties = $propertiesStmt->fetchAll();

$msgParts = $message ? explode('|', $message, 2) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PropVault — My Queries</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav>
  <a href="client.php" class="nav-logo">Prop<span>Vault</span></a>
  <div class="nav-links">
    <a href="client.php">Browse</a>
    <a href="queries.php" class="active">My Queries</a>
    <a href="book_appointments.php">Appointments</a>
    <a href="my_bookings.php">My Bookings</a>
    <a href="logout.php" class="nav-logout">Logout</a>
  </div>
</nav>

<div class="container">
  <h2>Submit a Query</h2>

  <?php if ($msgParts): ?>
    <p class="<?= $msgParts[0] ?>"><?= htmlspecialchars($msgParts[1]) ?></p>
  <?php endif; ?>

  <form method="POST">
    <label>Select Property</label>
    <select name="property_id" required>
      <?php foreach ($properties as $p): ?>
        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['property_name']) ?></option>
      <?php endforeach; ?>
    </select>
    <label>Phone Number</label>
    <input type="text" name="phone_number" value="<?= htmlspecialchars($phone_number) ?>" placeholder="Your phone number" required>
    <label>Your Query</label>
    <textarea name="query" placeholder="Describe your query in detail..." required></textarea>
    <button type="submit" name="send_query">Submit Query</button>
  </form>
</div>

<div class="container">
  <h2>My Queries & Responses</h2>

  <?php if (empty($queries)): ?>
    <p style="color:#718096;text-align:center;padding:30px 0;">No queries submitted yet.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Property</th>
          <th>Query</th>
          <th>Phone</th>
          <th>Admin Response</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($queries as $q): ?>
          <tr>
            <td><strong><?= htmlspecialchars($q['property_name']) ?></strong></td>
            <td><?= htmlspecialchars($q['query']) ?></td>
            <td><?= htmlspecialchars($q['phone_number']) ?></td>
            <td>
              <?php if ($q['response']): ?>
                <span class="badge badge-green"><?= htmlspecialchars($q['response']) ?></span>
              <?php else: ?>
                <span class="badge badge-gold">Pending...</span>
              <?php endif; ?>
            </td>
            <td style="font-size:12px;color:#718096;"><?= htmlspecialchars($q['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

</body>
</html>

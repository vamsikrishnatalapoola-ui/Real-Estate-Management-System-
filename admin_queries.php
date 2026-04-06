<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: index.php'); exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['respond_query'])) {
    $query_id = intval($_POST['query_id']);
    $response = trim($_POST['response']);
    if (!empty($response)) {
        $stmt = $conn->prepare("UPDATE property_queries SET response = ?, responded_at = NOW() WHERE id = ?");
        $stmt->execute([$response, $query_id]);
        $message = "success|Response sent successfully!";
    } else {
        $message = "error|Response cannot be empty.";
    }
}

$queries = $conn->query("
    SELECT pq.id, pq.query, pq.response, COALESCE(pq.phone_number,'N/A') AS phone_number,
           pq.created_at, p.property_name, u.username
    FROM property_queries pq
    JOIN properties p ON pq.property_id = p.id
    JOIN users u ON pq.user_id = u.id
    ORDER BY pq.created_at DESC
")->fetchAll();

$msgParts = $message ? explode('|', $message, 2) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PropVault — Manage Queries</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav>
  <a href="admin.php" class="nav-logo">Prop<span>Vault</span></a>
  <div class="nav-links">
    <a href="admin.php">Dashboard</a>
    <a href="customers.php">Customers</a>
    <a href="appointments.php">Appointments</a>
    <a href="admin_queries.php" class="active">Queries</a>
    <a href="manage_users.php">Users</a>
    <a href="logout.php" class="nav-logout">Logout</a>
  </div>
</nav>

<div class="container">
  <h2>Manage Queries</h2>

  <?php if ($msgParts): ?>
    <p class="<?= $msgParts[0] ?>"><?= htmlspecialchars($msgParts[1]) ?></p>
  <?php endif; ?>

  <?php if (empty($queries)): ?>
    <p style="color:#718096;text-align:center;padding:40px 0;">No queries submitted yet.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Property</th>
          <th>User</th>
          <th>Phone</th>
          <th>Query</th>
          <th>Current Response</th>
          <th>Respond</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($queries as $q): ?>
          <tr>
            <td><strong><?= htmlspecialchars($q['property_name']) ?></strong></td>
            <td><?= htmlspecialchars($q['username']) ?></td>
            <td><?= htmlspecialchars($q['phone_number']) ?></td>
            <td><?= htmlspecialchars($q['query']) ?></td>
            <td>
              <?php if ($q['response']): ?>
                <span class="badge badge-green"><?= htmlspecialchars($q['response']) ?></span>
              <?php else: ?>
                <span class="badge badge-gold">Pending</span>
              <?php endif; ?>
            </td>
            <td>
              <form method="POST" style="display:flex;gap:8px;align-items:flex-start;flex-direction:column;">
                <input type="hidden" name="query_id" value="<?= $q['id'] ?>">
                <textarea name="response" placeholder="Type your response..." style="width:220px;min-height:60px;margin:0;"><?= htmlspecialchars($q['response'] ?? '') ?></textarea>
                <button type="submit" name="respond_query" style="margin:0;padding:7px 16px;">Send</button>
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

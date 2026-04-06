<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
$user_id = $_SESSION['user']['id'];

$queriesStmt = $conn->prepare("
    SELECT pq.query, pq.response, pq.created_at, p.property_name
    FROM property_queries pq
    JOIN properties p ON pq.property_id = p.id
    WHERE pq.user_id = ?
    ORDER BY pq.created_at DESC
");
$queriesStmt->execute([$user_id]);
$queries = $queriesStmt->fetchAll();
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
    <a href="queries.php">Submit Query</a>
    <a href="user_queries.php" class="active">My Queries</a>
    <a href="logout.php" class="nav-logout">Logout</a>
  </div>
</nav>

<div class="container">
  <h2>My Queries</h2>
  <?php if (empty($queries)): ?>
    <p style="color:#718096;text-align:center;padding:30px 0;">No queries submitted yet.</p>
  <?php else: ?>
    <table>
      <thead><tr><th>Property</th><th>Query</th><th>Response</th><th>Date</th></tr></thead>
      <tbody>
        <?php foreach ($queries as $q): ?>
          <tr>
            <td><?= htmlspecialchars($q['property_name']) ?></td>
            <td><?= htmlspecialchars($q['query']) ?></td>
            <td><?= $q['response'] ? '<span class="badge badge-green">'.htmlspecialchars($q['response']).'</span>' : '<span class="badge badge-gold">Pending</span>' ?></td>
            <td style="font-size:12px;color:#718096;"><?= htmlspecialchars($q['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
</body>
</html>

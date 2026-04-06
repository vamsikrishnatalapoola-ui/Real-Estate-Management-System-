<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: index.php'); exit;
}

$message = '';

if (isset($_POST['change_role'])) {
    $user_id  = intval($_POST['user_id']);
    $new_role = $_POST['role'];
    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->execute([$new_role, $user_id]);
    $message = "success|User role updated successfully!";
}

$users = $conn->query("SELECT id, username, role FROM users ORDER BY id ASC")->fetchAll();
$msgParts = $message ? explode('|', $message, 2) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PropVault — Manage Users</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav>
  <a href="admin.php" class="nav-logo">Prop<span>Vault</span></a>
  <div class="nav-links">
    <a href="admin.php">Dashboard</a>
    <a href="customers.php">Customers</a>
    <a href="appointments.php">Appointments</a>
    <a href="admin_queries.php">Queries</a>
    <a href="manage_users.php" class="active">Users</a>
    <a href="logout.php" class="nav-logout">Logout</a>
  </div>
</nav>

<div class="container">
  <h2>Manage Users</h2>

  <?php if ($msgParts): ?>
    <p class="<?= $msgParts[0] ?>"><?= htmlspecialchars($msgParts[1]) ?></p>
  <?php endif; ?>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Username</th>
        <th>Current Role</th>
        <th>Change Role</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td style="color:#718096;"><?= $u['id'] ?></td>
          <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
          <td>
            <span class="badge <?= $u['role'] === 'admin' ? 'badge-navy' : 'badge-gold' ?>">
              <?= ucfirst($u['role']) ?>
            </span>
          </td>
          <td>
            <?php if ($u['id'] === $_SESSION['user']['id']): ?>
              <span style="font-size:13px;color:#718096;font-style:italic;">Current session</span>
            <?php else: ?>
              <form method="POST" style="flex-direction:row;gap:10px;align-items:center;">
                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                <select name="role" style="width:auto;display:inline-block;margin:0;padding:7px 32px 7px 12px;">
                  <option value="client" <?= $u['role']==='client'?'selected':'' ?>>Client</option>
                  <option value="admin"  <?= $u['role']==='admin' ?'selected':'' ?>>Admin</option>
                </select>
                <button type="submit" name="change_role" style="margin:0;padding:8px 18px;">Update</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

</body>
</html>

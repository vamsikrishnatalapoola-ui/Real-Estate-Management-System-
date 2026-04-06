<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: index.php'); exit;
}

$message = '';
$searchTerm = trim($_GET['search'] ?? '');

// Add Customer
if (isset($_POST['add_customer'])) {
    $stmt = $conn->prepare("INSERT INTO customers (name,telephone,email,demographic,budget,plot_area,requirements,date_met) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->execute([
        $_POST['name'], $_POST['telephone'], $_POST['email'],
        $_POST['demographic'], $_POST['budget'], $_POST['plot_area'],
        $_POST['requirements'], $_POST['date_met']
    ]);
    $message = "success|Customer added successfully!";
}

// Delete Customer
if (isset($_POST['delete_customer'])) {
    $conn->prepare("DELETE FROM customers WHERE id = ?")->execute([intval($_POST['customer_id'])]);
    $message = "success|Customer deleted.";
}

// Update Customer
if (isset($_POST['update_customer'])) {
    $stmt = $conn->prepare("UPDATE customers SET name=?,telephone=?,email=?,demographic=?,budget=?,plot_area=?,requirements=?,date_met=? WHERE id=?");
    $stmt->execute([
        $_POST['name'],$_POST['telephone'],$_POST['email'],
        $_POST['demographic'],$_POST['budget'],$_POST['plot_area'],
        $_POST['requirements'],$_POST['date_met'],intval($_POST['customer_id'])
    ]);
    $message = "success|Customer updated!";
}

// Fetch customers
$sql  = "SELECT * FROM customers" . ($searchTerm ? " WHERE name LIKE :s" : "") . " ORDER BY date_met DESC";
$stmt = $conn->prepare($sql);
if ($searchTerm) $stmt->bindValue(':s', "%$searchTerm%");
$stmt->execute();
$customers = $stmt->fetchAll();

// Modify fetch
$modifyCust = null;
if (isset($_GET['modify_customer'])) {
    $stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
    $stmt->execute([intval($_GET['customer_id'])]);
    $modifyCust = $stmt->fetch();
}

$msgParts = $message ? explode('|', $message, 2) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PropVault — Customers</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<nav>
  <a href="admin.php" class="nav-logo">Prop<span>Vault</span></a>
  <div class="nav-links">
    <a href="admin.php">Dashboard</a>
    <a href="customers.php" class="active">Customers</a>
    <a href="appointments.php">Appointments</a>
    <a href="admin_queries.php">Queries</a>
    <a href="manage_users.php">Users</a>
    <a href="logout.php" class="nav-logout">Logout</a>
  </div>
</nav>

<!-- Search -->
<div class="container">
  <h2>Search Customer</h2>
  <form method="GET" style="flex-direction:row;gap:12px;align-items:center;">
    <input type="text" name="search" placeholder="Search by name..." value="<?= htmlspecialchars($searchTerm) ?>" style="max-width:320px;margin:0;">
    <button type="submit" style="margin:0;">Search</button>
    <?php if ($searchTerm): ?>
      <a href="customers.php" style="margin-left:8px;">Clear</a>
    <?php endif; ?>
  </form>
</div>

<!-- Add Customer -->
<div class="container">
  <h2>Add Customer</h2>

  <?php if ($msgParts): ?>
    <p class="<?= $msgParts[0] ?>"><?= htmlspecialchars($msgParts[1]) ?></p>
  <?php endif; ?>

  <form method="POST" class="customer-form">
    <div class="form-row">
      <div>
        <label>Full Name</label>
        <input type="text" name="name" placeholder="Customer full name" required>
      </div>
      <div>
        <label>Telephone</label>
        <input type="text" name="telephone" placeholder="Phone number" required>
      </div>
      <div>
        <label>Email</label>
        <input type="email" name="email" placeholder="Email address" required>
      </div>
      <div>
        <label>Demographic</label>
        <input type="text" name="demographic" placeholder="e.g. Family, Professional">
      </div>
    </div>
    <div class="form-row">
      <div>
        <label>Budget (₹)</label>
        <input type="number" step="0.01" name="budget" placeholder="e.g. 5000000">
      </div>
      <div>
        <label>Plot Area (sq.ft.)</label>
        <input type="text" name="plot_area" placeholder="e.g. 1200">
      </div>
      <div>
        <label>Date Met</label>
        <input type="date" name="date_met">
      </div>
    </div>
    <label>Requirements</label>
    <textarea name="requirements" placeholder="Describe customer requirements..."></textarea>
    <button type="submit" name="add_customer">Add Customer</button>
  </form>
</div>

<!-- Customer Records -->
<div class="container">
  <h2>Customer Records
    <span style="font-size:15px;font-weight:400;color:#718096;font-family:'DM Sans',sans-serif;">
      (<?= count($customers) ?> record<?= count($customers) !== 1 ? 's' : '' ?>)
    </span>
  </h2>

  <?php if (empty($customers)): ?>
    <p style="color:#718096;text-align:center;padding:30px 0;">
      <?= $searchTerm ? 'No customers found matching "' . htmlspecialchars($searchTerm) . '".' : 'No customer records yet.' ?>
    </p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>Telephone</th>
          <th>Email</th>
          <th>Budget</th>
          <th>Plot Area</th>
          <th>Requirements</th>
          <th>Date Met</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($customers as $c): ?>
          <tr>
            <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
            <td><?= htmlspecialchars($c['telephone']) ?></td>
            <td><?= htmlspecialchars($c['email']) ?></td>
            <td>₹<?= number_format($c['budget']) ?></td>
            <td><?= htmlspecialchars($c['plot_area']) ?></td>
            <td style="max-width:180px;font-size:13px;color:#4a5568;"><?= htmlspecialchars($c['requirements']) ?></td>
            <td style="font-size:13px;color:#718096;"><?= htmlspecialchars($c['date_met']) ?></td>
            <td>
              <form method="POST" style="display:inline;">
                <input type="hidden" name="customer_id" value="<?= $c['id'] ?>">
                <button type="submit" name="delete_customer" onclick="return confirm('Delete this customer?');">Delete</button>
              </form>
              <form method="GET" style="display:inline;">
                <input type="hidden" name="customer_id" value="<?= $c['id'] ?>">
                <button type="submit" name="modify_customer">Modify</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <!-- Modify Form -->
  <?php if ($modifyCust): ?>
    <h3>Modify Customer: <?= htmlspecialchars($modifyCust['name']) ?></h3>
    <form method="POST">
      <input type="hidden" name="customer_id" value="<?= $modifyCust['id'] ?>">
      <div class="form-row">
        <div>
          <label>Full Name</label>
          <input type="text" name="name" value="<?= htmlspecialchars($modifyCust['name']) ?>" required>
        </div>
        <div>
          <label>Telephone</label>
          <input type="text" name="telephone" value="<?= htmlspecialchars($modifyCust['telephone']) ?>" required>
        </div>
        <div>
          <label>Email</label>
          <input type="email" name="email" value="<?= htmlspecialchars($modifyCust['email']) ?>" required>
        </div>
        <div>
          <label>Demographic</label>
          <input type="text" name="demographic" value="<?= htmlspecialchars($modifyCust['demographic']) ?>">
        </div>
      </div>
      <div class="form-row">
        <div>
          <label>Budget (₹)</label>
          <input type="number" step="0.01" name="budget" value="<?= htmlspecialchars($modifyCust['budget']) ?>">
        </div>
        <div>
          <label>Plot Area</label>
          <input type="text" name="plot_area" value="<?= htmlspecialchars($modifyCust['plot_area']) ?>">
        </div>
        <div>
          <label>Date Met</label>
          <input type="date" name="date_met" value="<?= htmlspecialchars($modifyCust['date_met']) ?>">
        </div>
      </div>
      <label>Requirements</label>
      <textarea name="requirements"><?= htmlspecialchars($modifyCust['requirements']) ?></textarea>
      <button type="submit" name="update_customer">Update Customer</button>
    </form>
  <?php endif; ?>
</div>

</body>
</html>

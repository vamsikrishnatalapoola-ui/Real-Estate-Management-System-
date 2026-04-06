<?php
include 'connect.php';

$message = '';
$type    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = MD5($_POST['password']);
    $role     = 'client';

    $checkStmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $checkStmt->execute([$username]);

    if ($checkStmt->rowCount() > 0) {
        $message = "Username already exists. Please choose another.";
        $type    = 'error';
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->execute([$username, $password, $role]);
        $message = "Registration successful! You can now log in.";
        $type    = 'success';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PropVault — Register</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="page-header">Prop<span>Vault</span> — Property Management System</div>

<div class="auth-wrapper">
  <div class="auth-box">
    <div class="auth-logo">Prop<span>Vault</span></div>
    <p class="auth-tagline">Create a new client account</p>

    <?php if ($message): ?>
      <p class="<?= $type ?>"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">
      <label>Username</label>
      <input type="text" name="username" placeholder="Choose a username" required autofocus>
      <label>Password</label>
      <input type="password" name="password" placeholder="Create a password" required>
      <button type="submit">Create Account</button>
    </form>

    <div class="auth-switch">
      Already have an account? <a href="index.php">Sign in</a>
    </div>
  </div>
</div>

</body>
</html>

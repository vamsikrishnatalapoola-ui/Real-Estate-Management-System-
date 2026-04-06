<?php
session_start();
if (isset($_SESSION['user'])) {
    header('Location: ' . ($_SESSION['user']['role'] === 'admin' ? 'admin.php' : 'client.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PropVault — Login</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="page-header">
  Prop<span>Vault</span> — Property Management System
</div>

<div class="auth-wrapper">
  <div class="auth-box">
    <div class="auth-logo">Prop<span>Vault</span></div>
    <p class="auth-tagline">Sign in to your account</p>

    <form method="POST" action="login.php">
      <label>Username</label>
      <input type="text" name="username" placeholder="Enter your username" required autofocus>
      <label>Password</label>
      <input type="password" name="password" placeholder="Enter your password" required>
      <button type="submit">Sign In</button>
    </form>

    <div class="auth-switch">
      Don't have an account? <a href="register.php">Register here</a>
    </div>

    <div class="demo-hint">
      <strong>Demo Credentials:</strong><br>
      Admin &mdash; username: <code>admin</code><br>
      Client &mdash; username: <code>ajay</code> / password: <code>123</code>
    </div>
  </div>
</div>

</body>
</html>

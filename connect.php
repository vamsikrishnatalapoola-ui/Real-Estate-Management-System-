<?php
$host        = 'localhost';
$db_name     = 'real_estate';
$db_user_name = 'root';   // Default XAMPP username
$db_user_pass = '';        // Default XAMPP password

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $db_user_name, $db_user_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("<p style='color:red;font-family:sans-serif;padding:20px;'>
         <strong>Database Connection Failed:</strong> " . htmlspecialchars($e->getMessage()) . "
         <br><small>Check connect.php credentials.</small></p>");
}
?>

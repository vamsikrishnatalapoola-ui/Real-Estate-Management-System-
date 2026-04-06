<?php
session_start();
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $stmt = $conn->prepare("UPDATE properties SET booked = TRUE WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: client.php');
    exit;
}
?>

<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'client') {
    header('Location: index.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $property_id = intval($_POST['property_id']);
    $user_name   = $_POST['user_name'];
    $user_phone  = $_POST['user_phone'];
    $user_email  = $_POST['user_email'];

    try {
        $conn->beginTransaction();
        $stmt = $conn->prepare("INSERT INTO bookings (property_id, user_name, user_phone, email) VALUES (?, ?, ?, ?)");
        $stmt->execute([$property_id, $user_name, $user_phone, $user_email]);
        $updateStmt = $conn->prepare("UPDATE properties SET property_status = 'sold' WHERE id = ?");
        $updateStmt->execute([$property_id]);
        $conn->commit();
        $_SESSION['success_message'] = "Booking confirmed! The property is now marked as sold.";
        header('Location: client.php');
        exit;
    } catch (Exception $e) {
        $conn->rollBack();
        $_SESSION['error_message'] = "Error: " . $e->getMessage();
        header('Location: client.php');
        exit;
    }
}
?>

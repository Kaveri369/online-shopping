<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit;
}

// Convert to integer to prevent SQL injection
$cart_id = (int)$_POST['id'];
$user_id = (int)$_SESSION['user_id'];

// Prevent user from deleting someone else's cart items
$conn->query("DELETE FROM cart WHERE id=$cart_id AND user_id=$user_id");

echo json_encode(['status' => 'success']);
?>
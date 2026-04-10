<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];

$conn->query("INSERT INTO cart(user_id, product_id, quantity) VALUES($user_id, $product_id, 1)");

echo json_encode(['status' => 'success', 'message' => 'Added to cart']);
?>
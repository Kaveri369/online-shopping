<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

$res = $conn->query("SELECT products.price 
FROM cart 
JOIN products ON cart.product_id = products.id
WHERE cart.user_id = $user_id");

$total = 0;
while($row = $res->fetch_assoc()){
  $total += $row['price'];
}

if ($total > 0) {
    $conn->query("INSERT INTO orders(user_id, total) VALUES($user_id, $total)");
    $conn->query("DELETE FROM cart WHERE user_id=$user_id");
    echo json_encode(['status' => 'success', 'message' => 'Order placed successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Cart is empty']);
}
?>
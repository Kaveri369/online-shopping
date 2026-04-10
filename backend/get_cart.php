<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT cart.id, products.name, products.price, cart.quantity 
FROM cart JOIN products ON cart.product_id=products.id WHERE cart.user_id=$user_id");

if (!$result) {
    // If the query fails (e.g. table doesn't exist)
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $conn->error]);
    exit;
}

$data = [];
while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
?>
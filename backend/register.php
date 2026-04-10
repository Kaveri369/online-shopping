<?php
include 'db.php';
header('Content-Type: application/json');

$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$password = $conn->real_escape_string($_POST['password']);

// Simple check
$res = $conn->query("SELECT id FROM users WHERE email='$email'");
if ($res->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Email already exists']);
    exit;
}

$conn->query("INSERT INTO users(name, email, password) VALUES('$name', '$email', '$password')");
echo json_encode(['status' => 'success', 'message' => 'Registered successfully']);
?>
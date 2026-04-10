<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

$email = $conn->real_escape_string($_POST['email']);
$password = $conn->real_escape_string($_POST['password']);

$res = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");

if($row = $res->fetch_assoc()){
  $_SESSION['user_id'] = $row['id'];
  echo json_encode(['status' => 'success', 'message' => 'Logged in successfully']);
} else {
  echo json_encode(['status' => 'error', 'message' => 'Invalid email or password']);
}
?>
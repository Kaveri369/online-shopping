<?php
$host = "localhost";
$user = "root";
$password = "";   
$database = "shopping_db";

// Mute warnings so JSON output doesn't get corrupted by PHP error text
$conn = @new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed. Did you import sql.sql?']);
    exit;
}
?>
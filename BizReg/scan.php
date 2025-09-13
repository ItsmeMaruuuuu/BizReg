<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "lgu3");
if ($conn->connect_error) {
    echo json_encode(['error' => $conn->connect_error]);
    exit();
}

// Fetch all permits
$sql = "SELECT permit_id, business_name, owner, address, status FROM permits";
$result = $conn->query($sql);

$permits = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $permits[] = $row;
    }
}

// Return JSON
echo json_encode($permits);

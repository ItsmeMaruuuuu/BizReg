<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "Admin") {
    header("Location: index.php"); // back to login
    exit();
}
$conn = new mysqli("localhost", "root", "", "Lgu3");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// fetch businesses for dashboard
$businesses = [];
$sql = "SELECT * FROM permits";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    $businesses = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>LGU3 – Business Registration & Renewal Dashboard</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    .risk-rail { height: 8px; border-radius: 9999px; background: #e5e7eb; overflow: hidden; }
    .risk-fill { height: 100%; border-radius: 9999px; background: linear-gradient(90deg,#8b5cf6,#f59e0b,#ef4444); }
    .card { background: white; border-radius: 12px; box-shadow: 0 4px 14px rgba(0,0,0,.06); }
    .badge { border-radius: 9999px; padding: 2px 8px; font-size: 12px; display: inline-block; }
    .btn-action { background: #f3f4f6; border-radius: 6px; padding: 4px 8px; font-size: 12px; }
  </style>
</head>
<body class="bg-gray-100 text-gray-900">
<div class="flex min-h-screen">

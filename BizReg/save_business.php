<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "lgu3");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $business_name = $conn->real_escape_string($_POST['business_name']);
    $owner = $conn->real_escape_string($_POST['owner_name']);
    $address = $conn->real_escape_string($_POST['address']);
    $nature = $conn->real_escape_string($_POST['nature_of_business']);

    $sql = "INSERT INTO permits (user_id, business_name, owner, address, nature_of_business, status, created_at)
            VALUES ('$user_id', '$business_name', '$owner', '$address', '$nature', 'Pending', NOW())";

    if ($conn->query($sql)) {
        header("Location: userpage.php?success=1#dashboard");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

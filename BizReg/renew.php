<?php
session_start();
$conn = new mysqli("localhost", "root", "", "lgu3");
if ($conn->connect_error) die("DB error");

if (isset($_POST['permit_id'])) {
    $id = intval($_POST['permit_id']);
    $sql = "UPDATE permits 
            SET expiration_date = DATE_ADD(CURDATE(), INTERVAL 1 YEAR), status='Valid' 
            WHERE permit_id='$id'";
    $conn->query($sql);
}
header("Location: adminpage.php#renewals");
exit();

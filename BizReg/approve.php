<?php
session_start();
if(!isset($_SESSION['username'])) { echo json_encode(['error'=>'Unauthorized']); exit(); }
if(!isset($_POST['permit_id'])){ echo json_encode(['error'=>'Missing permit ID']); exit(); }

$permit_id = $_POST['permit_id'];
$conn = new mysqli("localhost","root","","lgu3");
if($conn->connect_error){ echo json_encode(['error'=>$conn->connect_error]); exit(); }

$sql = "UPDATE permits SET status='Valid' WHERE permit_id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s",$permit_id);

if($stmt->execute()){ echo json_encode(['success'=>true]); }
else { echo json_encode(['error'=>'Update failed']); }
?>

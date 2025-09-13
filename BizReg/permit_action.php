<?php
// permit_action.php
header('Content-Type: application/json');
session_start();
if(!isset($_SESSION['username'])){
    echo json_encode(['success'=>false,'error'=>'Not logged in']);
    exit;
}

$conn = new mysqli("localhost", "root", "", "lgu3");
if($conn->connect_error){
    echo json_encode(['success'=>false,'error'=>'DB connection failed']);
    exit;
}

if(!isset($_POST['permit_id'], $_POST['action'])){
    echo json_encode(['success'=>false,'error'=>'Missing parameters']);
    exit;
}

$permit_id = intval($_POST['permit_id']);
$action = $_POST['action'];

if($action === 'approve'){
    $conn->query("UPDATE permits SET status='Approved' WHERE permit_id='$permit_id'");
    $status = 'Approved';
} elseif($action === 'deny'){
    $conn->query("UPDATE permits SET status='Rejected' WHERE permit_id='$permit_id'");
    $status = 'Rejected';
} elseif($action === 'renew'){
    $conn->query("UPDATE permits SET expiration_date=DATE_ADD(CURDATE(), INTERVAL 1 YEAR), status='Valid' WHERE permit_id='$permit_id'");
    $status = 'Valid';
} else {
    echo json_encode(['success'=>false,'error'=>'Invalid action']);
    exit;
}

echo json_encode(['success'=>true,'status'=>$status]);

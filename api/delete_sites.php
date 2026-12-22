<?php
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    echo json_encode(['success'=>false, 'message'=>'Unauthorized']);
    exit();
}

include '../db.php';

$id = intval($_POST['siteId'] ?? 0);
if(!$id){
    echo json_encode(['success'=>false, 'message'=>'Invalid site ID']);
    exit();
}

$stmt = $conn->prepare("DELETE FROM sites WHERE site_id=?");
$stmt->bind_param("i", $id);

if($stmt->execute()){
    echo json_encode(['success'=>true, 'message'=>'Site deleted successfully']);
} else {
    echo json_encode(['success'=>false, 'message'=>'Database error']);
}

$stmt->close();
$conn->close();
?>

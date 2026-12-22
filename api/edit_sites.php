<?php
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    echo json_encode(['success'=>false, 'message'=>'Unauthorized']);
    exit();
}

include '../db.php';

$id = intval($_POST['siteId'] ?? 0);
$name = trim($_POST['siteName'] ?? '');
$address = trim($_POST['siteAddress'] ?? '');

if(!$id || !$name || !$address){
    echo json_encode(['success'=>false, 'message'=>'All fields are required']);
    exit();
}

$stmt = $conn->prepare("UPDATE sites SET site_name=?, site_address=? WHERE site_id=?");
$stmt->bind_param("ssi", $name, $address, $id);

if($stmt->execute()){
    echo json_encode(['success'=>true, 'message'=>'Site updated successfully']);
} else {
    echo json_encode(['success'=>false, 'message'=>'Database error']);
}

$stmt->close();
$conn->close();
?>

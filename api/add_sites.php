<?php
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    echo json_encode(['success'=>false, 'message'=>'Unauthorized']);
    exit();
}

include '../db.php';

$name = trim($_POST['name'] ?? '');
$address = trim($_POST['address'] ?? '');

if(!$name || !$address){
    echo json_encode(['success'=>false, 'message'=>'All fields are required']);
    exit();
}

$stmt = $conn->prepare("INSERT INTO sites (site_name, site_address) VALUES (?, ?)");
$stmt->bind_param("ss", $name, $address);

if($stmt->execute()){
    echo json_encode(['success'=>true, 'message'=>'Site added successfully']);
} else {
    echo json_encode(['success'=>false, 'message'=>'Database error']);
}

$stmt->close();
$conn->close();
?>

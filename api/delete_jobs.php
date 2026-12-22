<?php
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    echo json_encode(['success'=>false, 'message'=>'Unauthorized']);
    exit();
}
include '../db.php';

$stmt = $conn->prepare("DELETE FROM jobs WHERE job_id=?");
$stmt->bind_param("i", $_POST['job_id']);

echo json_encode([
    "success" => $stmt->execute()
]);

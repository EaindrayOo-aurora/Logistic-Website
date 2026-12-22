<?php
session_start();
header('Content-Type: application/json');
if(!isset($_SESSION['user_id'])) exit;
include '../db.php';

if(!isset($_POST['id'])){
    echo json_encode(["success"=>false,"message"=>"Missing ID"]); exit;
}

$stmt=$conn->prepare("DELETE FROM vehicles WHERE vehicle_id=?");
$stmt->bind_param("s", $_POST['id']);
echo json_encode(["success"=>$stmt->execute(), "message"=>$stmt->error]);

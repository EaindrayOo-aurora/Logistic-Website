<?php
session_start();
header('Content-Type: application/json');
if(!isset($_SESSION['user_id'])){
    echo json_encode(['success'=>false]);
    exit();
}

include '../db.php';

$today = date("Y-m-d");
if ($_POST['start_date'] < $today) {
    echo json_encode(['success'=>false, 'message'=>"Start date cannot be in the past."]);
    exit();
}

$isHazardous = ($_POST['classification'] === 'Hazardous') ? 1 : 0;
$status = 0; // Always Outstanding

$stmt = $conn->prepare("
INSERT INTO jobs
(good_name, good_weight, good_size, good_quantity, is_hazardous,
 start_date, end_date, origin_site, destination_site, job_status, vehicle_id)
VALUES (?,?,?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
    "siiiissiiii",
    $_POST['good_name'],
    $_POST['good_weight'],
    $_POST['good_size'],
    $_POST['good_quantity'],
    $isHazardous,
    $_POST['start_date'],
    $_POST['end_date'],
    $_POST['origin_site'],
    $_POST['destination_site'],
    $status,
    $_POST['vehicle_id']
);

echo json_encode(["success"=>$stmt->execute()]);

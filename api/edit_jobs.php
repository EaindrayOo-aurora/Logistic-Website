<?php
session_start();
header('Content-Type: application/json');
if(!isset($_SESSION['user_id'])){
    echo json_encode(['success'=>false]);
    exit();
}

include '../db.php';

$isHazardous = ($_POST['classification'] === 'Hazardous') ? 1 : 0;
$status = isset($_POST['job_status']) ? intval($_POST['job_status']) : 0;

$stmt = $conn->prepare("
UPDATE jobs SET
good_name=?,
good_weight=?,
good_size=?,
good_quantity=?,
is_hazardous=?,
start_date=?,
end_date=?,
origin_site=?,
destination_site=?,
job_status=?,
vehicle_id=?
WHERE job_id=?
");

$stmt->bind_param(
    "siiiissiiiii",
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
    $_POST['vehicle_id'],
    $_POST['job_id']
);

echo json_encode(["success"=>$stmt->execute()]);

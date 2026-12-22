<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

include '../db.php';

if (
    empty($_POST['vehicle_type']) ||
    empty($_POST['home_site'])
) {
    echo json_encode(["success" => false, "message" => "Missing fields"]);
    exit;
}

$vehicle_type = (int) $_POST['vehicle_type'];
$home_site    = (int) $_POST['home_site'];

$stmt = $conn->prepare("
    INSERT INTO vehicles (vehicle_type, home_site)
    VALUES (?, ?)
");
$stmt->bind_param("ii", $vehicle_type, $home_site);

$success = $stmt->execute();

echo json_encode([
    "success" => $success,
    "message" => $success ? "Vehicle added" : $stmt->error
]);

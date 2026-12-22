<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

include '../db.php';

if (
    empty($_POST['vehicle_id_db']) ||
    empty($_POST['vehicle_type']) ||
    empty($_POST['home_site'])
) {
    echo json_encode(["success" => false, "message" => "Missing fields"]);
    exit;
}

$vehicle_id = $_POST['vehicle_id_db'];
$type       = $_POST['vehicle_type'];
$site       = $_POST['home_site'];

$stmt = $conn->prepare("
    UPDATE vehicles 
    SET vehicle_type = ?, home_site = ?
    WHERE vehicle_id = ?
");

$stmt->bind_param("iis", $type, $site, $vehicle_id);

$success = $stmt->execute();

echo json_encode([
    "success" => $success,
    "message" => $success ? "Updated" : $stmt->error
]);

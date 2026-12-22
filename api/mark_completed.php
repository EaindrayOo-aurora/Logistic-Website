<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false]);
    exit();
}

include '../db.php';

$job_id = (int)($_POST['job_id'] ?? 0);

$stmt = $conn->prepare(
    "UPDATE jobs SET job_status = 1 WHERE job_id = ?"
);
$stmt->bind_param("i", $job_id);

echo json_encode([
    'success' => $stmt->execute()
]);

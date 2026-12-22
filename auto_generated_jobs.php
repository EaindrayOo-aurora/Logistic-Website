<?php
header('Content-Type: application/json');
require_once 'db.php';

/* ---------- Random Product Data ---------- */
$goods = ['Electronics', 'Furniture', 'Clothing', 'Food Items', 'Medical Supplies', 'Machinery'];
$good_name = $goods[array_rand($goods)];
$good_weight = rand(10, 7000);     // kg
$good_size = rand(1, 4);           // size category
$good_quantity = rand(1, 20);
$is_hazardous = rand(0, 1);

/* ---------- Dates ---------- */
$start_date = date('Y-m-d');
$end_date = date('Y-m-d', strtotime('+' . rand(1, 20) . ' days'));

/* ---------- Get Random Sites ---------- */
$sites = [];
$result = $conn->query("SELECT site_id FROM sites");

while ($row = $result->fetch_assoc()) {
    $sites[] = $row['site_id'];
}

if (count($sites) < 2) {
    echo json_encode("Not enough sites available");
    exit;
}

$origin_site = $sites[array_rand($sites)];
do {
    $destination_site = $sites[array_rand($sites)];
} while ($destination_site == $origin_site);

/* ---------- Get Random Vehicle ---------- */
$vehicles = [];
$result = $conn->query("SELECT vehicle_id FROM vehicles");

while ($row = $result->fetch_assoc()) {
    $vehicles[] = $row['vehicle_id'];
}

if (empty($vehicles)) {
    echo json_encode("No vehicles available");
    exit;
}

$vehicle_id = $vehicles[array_rand($vehicles)];

/* ---------- Job Status ---------- */
// 0 = Outstanding, 1 = In Progress, 2 = Completed
$job_status = 0;

/* ---------- Insert Job ---------- */
$stmt = $conn->prepare("
    INSERT INTO jobs 
    (
        good_name,
        good_weight,
        good_size,
        good_quantity,
        is_hazardous,
        start_date,
        end_date,
        origin_site,
        destination_site,
        job_status,
        vehicle_id
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "siiiissiiii",
    $good_name,
    $good_weight,
    $good_size,
    $good_quantity,
    $is_hazardous,
    $start_date,
    $end_date,
    $origin_site,
    $destination_site,
    $job_status,
    $vehicle_id
);

if ($stmt->execute()) {
    echo json_encode("Auto-generated job created successfully");
} else {
    echo json_encode("Error creating job");
}

$stmt->close();
$conn->close();

?>

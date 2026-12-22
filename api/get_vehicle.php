<?php
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

include '../db.php';

$sql = "
SELECT
    v.vehicle_id,
    v.vehicle_type,
    v.home_site,
    vt.name AS type_name,
    s.site_name
FROM vehicles v
JOIN vehicle_types vt ON v.vehicle_type = vt.id
JOIN sites s ON v.home_site = s.site_id
ORDER BY v.vehicle_id ASC
";

$res = $conn->query($sql);

if(!$res) {
    echo json_encode(["error" => $conn->error]);
    exit;
}

$data = [];
while($row = $res->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);

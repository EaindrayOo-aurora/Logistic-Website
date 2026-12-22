<?php
include '../db.php';

$sql = "
    SELECT 
        v.vehicle_id,
        vt.name AS vehicle_type
    FROM vehicles v
    JOIN vehicle_types vt ON v.vehicle_type = vt.id
    ORDER BY v.vehicle_id
";

$res = $conn->query($sql);

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

<?php
include '../db.php';

$id = intval($_GET['id']);

$sql = "
SELECT 
  v.vehicle_id,
  vt.name,
  vt.max_weight,
  vt.max_space
FROM vehicles v
JOIN vehicle_types vt ON v.vehicle_type = vt.id
WHERE v.vehicle_id = $id
";

$res = $conn->query($sql);
echo json_encode($res->fetch_assoc());

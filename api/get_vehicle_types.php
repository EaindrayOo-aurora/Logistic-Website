<?php
session_start();
header('Content-Type: application/json');
if(!isset($_SESSION['user_id'])) exit;

include '../db.php';
$res = $conn->query("SELECT id, name FROM vehicle_types");
$data = [];
while($row=$res->fetch_assoc()) $data[]=$row;
echo json_encode($data);

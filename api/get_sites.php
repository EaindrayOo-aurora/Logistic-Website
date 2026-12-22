<?php
session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    http_response_code(401);
    echo json_encode([]);
    exit();
}

include '../db.php';

$sql = "SELECT site_id, site_name, site_address FROM sites ORDER BY site_id ASC";
$result = $conn->query($sql);

$sites = [];
if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $sites[] = [
            'id' => $row['site_id'],
            'name' => $row['site_name'],
            'address' => $row['site_address']
        ];
    }
}

echo json_encode($sites);
$conn->close();
?>

<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit();
}

include '../db.php';

$where = "WHERE 1=1";

/* STATUS FILTER */
if (isset($_GET['status']) && $_GET['status'] !== 'all') {
    $status = (int)$_GET['status'];
    $where .= " AND j.job_status = $status";
}

/* SITE FILTER */
if (isset($_GET['site']) && $_GET['site'] !== 'all') {
    $site = (int)$_GET['site'];
    $where .= " AND (j.origin_site = $site OR j.destination_site = $site)";
}

//search filter
if (!empty($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);
    $where .= " AND (
        j.good_name LIKE '%$search%' OR
        j.job_id LIKE '%$search%' OR
        s1.site_name LIKE '%$search%' OR
        s2.site_name LIKE '%$search%'
    )";
}

/* FINAL QUERY */
$sql = "
SELECT j.*, 
       vt.name AS vehicle_name,
       s1.site_name AS origin_site_name,
       s2.site_name AS destination_site_name
FROM jobs j
LEFT JOIN vehicle_types vt ON j.vehicle_id = vt.id
LEFT JOIN sites s1 ON j.origin_site = s1.site_id
LEFT JOIN sites s2 ON j.destination_site = s2.site_id
$where
ORDER BY j.job_id ASC
";

$res = $conn->query($sql);
$data = [];

while ($row = $res->fetch_assoc()) {
    $row['classification'] = $row['is_hazardous']
        ? 'Hazardous'
        : 'Non-Hazardous';
    $data[] = $row;
}

echo json_encode($data);

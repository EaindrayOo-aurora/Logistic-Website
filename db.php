<?php
$host = "localhost";
$user = "root";
$pass = "Edo$$**_2711";
$db   = "logistics_uk";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed");
}
?>

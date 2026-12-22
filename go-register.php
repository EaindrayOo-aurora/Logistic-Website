<?php
session_start();

/* allow one-time access */
$_SESSION['from_login'] = true;

header("Location: reg.php");
exit();

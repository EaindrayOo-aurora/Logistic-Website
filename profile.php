<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Profile | Liverpool Logistics</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #9bbaf0;
            font-family: "Segoe UI", sans-serif;
        }

        .profile-wrap {
            max-width: 520px;
            margin: 120px auto;
        }

        .profile-card {
            background: rgba(255, 255, 255, .85);
            backdrop-filter: blur(12px);
            border-radius: 26px;
            padding: 40px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, .25);
        }

        .profile-card h3 {
            font-weight: 800;
            margin-bottom: 30px;
        }

        .profile-field {
            margin-bottom: 20px;
        }

        .profile-label {
            font-size: .85rem;
            opacity: .7;
            margin-bottom: 5px;
        }

        .profile-value {
            font-size: 1.05rem;
            font-weight: 600;
        }

        /* ================= NAVBAR ================= */
        .navbar {
            background: linear-gradient(90deg, #1d3557, #457b9d);
            box-shadow: 0 6px 20px rgba(0, 0, 0, .2);
        }

        .navbar .nav-link {
            color: #e5e7eb !important;
            font-weight: 500;
            padding: 8px 14px;
            transition: .3s ease;
        }

        .navbar .nav-link:hover {
            color: #fff !important;
        }

        .navbar .nav-link.active {
            color: #f59e0b !important;
            font-size: large;
            font-weight: 900;
            border-radius: 0 0 12px 12px;
        }

        @media (min-width: 992px) {
            .navbar {
                position: fixed;
                top: 0;
                width: 100%;
                z-index: 1030;
            }

            body {
                padding-top: 70px;
            }
        }
    </style>
</head>

<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
                <img src="images/logo.webp" width="34" class="me-2">Liverpool Logistics
            </a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fa fa-home"></i> Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="sites.php"><i class="fa fa-map"></i> Sites</a></li>
                    <li class="nav-item"><a class="nav-link" href="jobs.php"><i class="fa fa-briefcase"></i> Jobs</a></li>
                    <li class="nav-item"><a class="nav-link" href="vehicles.php"><i class="fa fa-truck"></i> Vehicles</a></li>
                    <li class="nav-item"><a class="nav-link active" href="profile.php"><i class="fa fa-user"></i> Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="profile-wrap">
        <div class="profile-card">

            <h3><i class="fa fa-user-circle"></i> My Profile</h3>

            <div class="profile-field">
                <div class="profile-label">Username</div>
                <div class="profile-value"><?= htmlspecialchars($user['username']) ?></div>
            </div>

            <div class="profile-field">
                <div class="profile-label">Email</div>
                <div class="profile-value"><?= htmlspecialchars($user['email']) ?></div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
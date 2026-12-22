<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Home | Liverpool Logistics</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        /* ================= BASE ================= */
        body {
            margin: 0;
            background: #9bbaf0;
            font-family: "Segoe UI", sans-serif;
            color: #0f172a;
        }

        section {
            padding: 90px 15px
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
            font-weight: 900;
            font-size: large;
            border-radius: 0 0 12px 12px;
            /* rounded bottom */
        }

        /* ================= HERO ================= */
        .hero {
            height: 75vh;
            background: url("images/slide1.png") center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            border-bottom-left-radius: 60px;
            border-bottom-right-radius: 60px;
        }

        .hero-content {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.85), rgba(245, 158, 11, 0.85));
            padding: 30px 40px;
            border-radius: 30px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .3);
            text-align: center;
            color: #fff;
            max-width: 650px;
            opacity: 0;
            transform: translateY(40px);
            animation: heroSlideIn 1s ease forwards;
        }

        .hero-content h1 {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 15px;
        }

        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 10px;
        }

        @keyframes heroSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* HERO DIVIDER */
        .hero-divider {
            width: 80px;
            height: 3px;
            margin: 20px auto 0 auto;
            background: linear-gradient(90deg, #2563eb, #22c55e, #f59e0b);
            border-radius: 2px;
        }

        /* ================= DASH CARDS ================= */
        .dashboard {
            max-width: 1200px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 30px;
            padding-top: 40px;
        }

        .dash-card {
            padding: 40px 30px;
            border-radius: 28px;
            background: rgba(255, 255, 255, .75);
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, .2);
            cursor: pointer;
            transition: .45s ease;
        }

        .dash-card:hover {
            transform: translateY(-12px) scale(1.03);
        }

        .jobs {
            border-left: 7px solid #2563eb
        }

        .sites {
            border-left: 7px solid #16a34a
        }

        .vehicles {
            border-left: 7px solid #ea580c
        }

        .profile {
            border-left: 7px solid #7c3aed
        }

        .dash-card i {
            font-size: 44px;
            margin-bottom: 15px;
        }

        .dash-card h4 {
            font-weight: 700;
        }

        .dash-card p {
            opacity: .85;
            font-size: .95rem;
        }

        /* ================= CARDS-ABOUT SEPARATOR ================= */
        .cards-separator {
            width: 80%;
            max-width: 600px;
            height: 4px;
            margin: 60px auto;
            background: linear-gradient(90deg, #2563eb, #22c55e, #f59e0b);
            border-radius: 2px;
        }

        /* ================= ABOUT ================= */
        .about {
            max-width: 1200px;
            margin: auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .about img {
            width: 100%;
            border-radius: 26px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, .3);
        }

        .about h2 {
            font-weight: 800;
        }

        /* ================= CONTACT ================= */
        .contact {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            color: #fff;
            text-align: center;
        }

        .contact a {
            color: #f59e0b;
        }

        /* ================= FOOTER ================= */
        footer {
            text-align: center;
            padding: 30px;
            color: #1e293b;
        }

        /* ================= RESPONSIVE ================= */
        @media(max-width:768px) {
            .hero-content h1 {
                font-size: 2.2rem
            }

            .about {
                grid-template-columns: 1fr
            }

            .hero-content {
                padding: 20px 25px
            }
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
                    <li class="nav-item"><a class="nav-link active" href="index.php"><i class="fa fa-home"></i> Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="sites.php"><i class="fa fa-map"></i> Sites</a></li>
                    <li class="nav-item"><a class="nav-link" href="jobs.php"><i class="fa fa-briefcase"></i> Jobs</a></li>
                    <li class="nav-item"><a class="nav-link" href="vehicles.php"><i class="fa fa-truck"></i> Vehicles</a></li>
                    <li class="nav-item"><a class="nav-link" href="profile.php"><i class="fa fa-user"></i> Profile</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-content">
            <h1>Welcome, <?= htmlspecialchars($username) ?></h1>
            <p>Smart control of jobs, sites & fleet operations</p>
            <div class="hero-divider"></div>
        </div>
    </section>

    <!-- DASHBOARD -->
    <section>
        <div class="dashboard">
            <div class="dash-card jobs" onclick="location.href='jobs.php'">
                <i class="fa fa-briefcase"></i>
                <h4>Manage Jobs</h4>
                <p>Create, track and control logistics jobs efficiently.</p>
            </div>

            <div class="dash-card sites" onclick="location.href='sites.php'">
                <i class="fa fa-location-dot"></i>
                <h4>View Sites</h4>
                <p>Monitor operational sites and assignments.</p>
            </div>

            <div class="dash-card vehicles" onclick="location.href='vehicles.php'">
                <i class="fa fa-truck-fast"></i>
                <h4>Fleet Vehicles</h4>
                <p>Track vehicles and manage availability.</p>
            </div>

            <div class="dash-card profile" onclick="location.href='profile.php'">
                <i class="fa fa-user-circle"></i>
                <h4>My Profile</h4>
                <p>View and manage your account information.</p>
            </div>
        </div>
    </section>

    <!-- SEPARATOR BETWEEN CARDS & ABOUT -->
    <div class="cards-separator"></div>

    <!-- ABOUT -->
    <section class="about" id="about">
        <img src="images/about-us.webp">
        <div>
            <h2>About Liverpool Logistics</h2>
            <p>
                We deliver intelligent logistics solutions using modern
                technology to streamline fleet, job and site operations
                across the UK.
            </p>
        </div>
    </section>

    <!-- CONTACT -->
    <section class="contact" id="contact">
        <h2>Contact Us</h2>
        <p>Email: <a href="mailto:info@liverpoollogistics.co.uk">info@liverpoollogistics.co.uk</a></p>
        <p>Phone: +44 20 7946 0958</p>
    </section>

    <footer>© 2025 Liverpool Logistics</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
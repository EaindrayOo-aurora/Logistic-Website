<?php
session_start();
require_once "db.php";

/*
|--------------------------------------------------------------------------
| ACCESS PROTECTION
|--------------------------------------------------------------------------
| Allow access ONLY if user came from login.php
*/
if (!isset($_SESSION['from_login'])) {
    header("Location: login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| AJAX HANDLER
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    header("Content-Type: application/json");

    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (strlen($password) < 8 || strlen($password) > 20 ||
    !preg_match("/[A-Z]/", $password) ||
    !preg_match("/[a-z]/", $password) ||
    !preg_match("/\d/", $password) ||
    !preg_match("/[!@#$%^&*()_+]/", $password)) {
    
    echo json_encode([
        "status" => "error",
        "field" => "password",
        "message" => "Password must be 8-20 chars, include upper, lower, number, special."
    ]);
    exit;
}

    /* PASSWORD MATCH */
    if ($password !== $confirm) {
        echo json_encode([
            "status" => "error",
            "field" => "confirm",
            "message" => "Passwords do not match."
        ]);
        exit;
    }


    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode([
            "status" => "error",
            "field" => "email",
            "message" => "Account already registered with this email."
        ]);
        exit;
    }
    $stmt->close();

    /* INSERT USER */
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare(
        "INSERT INTO users (username, email, password) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $username, $email, $hash);

    if ($stmt->execute()) {
        unset($_SESSION['from_login']); // one-time access
        echo json_encode([
            "status" => "success",
            "message" => "Registration successful! Please login."
        ]);
    }

    $stmt->close();
    $conn->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Register | Liverpool Logistics</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* PASSWORD TOGGLE BUTTON */
        .input-group .btn-toggle-pass {
            border-left: 0;
            background: #f1f5f9;
            color: #1e293b;
            transition: background 0.3s, color 0.3s;
            border-top-right-radius: 0.375rem;
            border-bottom-right-radius: 0.375rem;
            cursor: pointer;
        }

        .input-group .btn-toggle-pass:hover {
            background: #e2e8f0;
            color: #2563eb;
        }

        .input-group .btn-toggle-pass:focus {
            box-shadow: none;
        }

        /* Adjust password input border radius to align with button */
        .input-group input[type="password"] {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
    </style>
</head>

<body class="d-flex align-items-center">

    <div class="container">
        <div class="auth-wrapper">

            <!-- LEFT -->
            <div class="auth-left">
                <img src="images/logo.webp" class="logo-animate" alt="Liverpool Logistics">
                <h1 class="welcome-title">Welcome to Liverpool Logistics</h1>
                <p class="welcome-text">
                    Reliable logistics solutions across the UK.
                </p>
            </div>

            <!-- RIGHT -->
            <div class="auth-right">
                <h3 class="text-center mb-3">Create Account</h3>

                <form id="registerForm">

                    <!-- USERNAME -->
                    <div class="mb-2">
                        <label class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div id="usernameError" class="error-box">Username must be 3–50 characters.</div>
                    </div>

                    <!-- EMAIL -->
                    <div class="mb-2">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div id="emailError" class="error-box"></div>
                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-2">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control" required id="passwordField">
                            <button type="button" class="btn btn-toggle-pass" id="togglePassword">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                        <div class="password-summary">
                            8–20 chars • upper • lower • number • special
                        </div>
                        <div id="passwordError" class="error-box">Password does not meet requirements.</div>
                    </div>

                    <!-- CONFIRM PASSWORD -->
                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                            <input type="password" name="confirm" class="form-control" required id="confirmField">
                            <button type="button" class="btn btn-toggle-pass" id="toggleConfirm">
                                <i class="bi bi-eye-slash"></i>
                            </button>
                        </div>
                        <div id="confirmError" class="error-box">Passwords do not match.</div>
                    </div>


                    <button class="btn btn-primary w-100">Register Account</button>

                    <p class="text-center mt-3">
                        Already have an account? <a href="login.php">Login</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(function() {

            // Hide error on typing
            $("input").on("input", function() {
                $(this).closest(".mb-2, .mb-3").find(".error-box").hide();
            });

            // PASSWORD TOGGLE
            const passwordField = document.getElementById("passwordField");
            const togglePassword = document.getElementById("togglePassword");

            togglePassword.addEventListener("click", function() {
                if (passwordField.type === "password") {
                    passwordField.type = "text";
                    this.querySelector("i").classList.remove("bi-eye-slash");
                    this.querySelector("i").classList.add("bi-eye");
                } else {
                    passwordField.type = "password";
                    this.querySelector("i").classList.remove("bi-eye");
                    this.querySelector("i").classList.add("bi-eye-slash");
                }
            });

            const confirmField = document.getElementById("confirmField");
            const toggleConfirm = document.getElementById("toggleConfirm");

            toggleConfirm.addEventListener("click", function() {
                if (confirmField.type === "password") {
                    confirmField.type = "text";
                    this.querySelector("i").classList.remove("bi-eye-slash");
                    this.querySelector("i").classList.add("bi-eye");
                } else {
                    confirmField.type = "password";
                    this.querySelector("i").classList.remove("bi-eye");
                    this.querySelector("i").classList.add("bi-eye-slash");
                }
            });


            // FORM SUBMIT
            $("#registerForm").submit(function(e) {
                e.preventDefault();
                $(".error-box").hide();

                let username = $("input[name='username']").val().trim();
                let email = $("input[name='email']").val().trim();
                let password = $("input[name='password']").val();
                let confirm = $("input[name='confirm']").val();
                let valid = true;

                if (username.length < 3 || username.length > 50) {
                    $("#usernameError").show();
                    valid = false;
                }
                if (!/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i.test(email)) {
                    $("#emailError").text("Enter a valid email address.").show();
                    valid = false;
                }
                let strong = password.length >= 8 && password.length <= 20 && /[A-Z]/.test(password) && /[a-z]/.test(password) && /\d/.test(password) && /[!@#$%^&*()_+]/.test(password);
                if (!strong) {
                    $("#passwordError").show();
                    valid = false;
                }
                if (password !== confirm) {
                    $("#confirmError").show();
                    valid = false;
                }
                if (!valid) return;

                $.ajax({
                    url: "reg.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        username,
                        email,
                        password,
                        confirm
                    },
                    success: function(res) {
                        $(".error-box").hide();
                        if (res.status === "error") {
                            $("#" + res.field + "Error").text(res.message).show();
                        }
                        if (res.status === "success") {
                            alert(res.message);
                            window.location.href = "login.php";
                        }
                    }
                });
            });
        });
    </script>

</html>
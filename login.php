<?php
session_start();
include "db.php";

if (isset($_SESSION['user_id'])) {
  header("Location: index.php");
  exit();
}

// Initialize error
$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows === 0) {
    $error = "Account does not exist.";
  } else {
    $row = $result->fetch_assoc();
    if (!password_verify($password, $row['password'])) {
      $error = "Incorrect password.";
    } else {
      // SUCCESS
      $_SESSION['user_id'] = $row['id'];
      $_SESSION['username'] = $row['username'];
      header("Location: index.php");
      exit();
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Login | Liverpool Logistics</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    /* ================= PASSWORD TOGGLER ================= */
    .input-group .btn#togglePassword {
      border-left: 0;
      background: #f1f5f9;
      /* light gray background */
      color: #1e293b;
      /* dark text color */
      transition: background 0.3s, color 0.3s;
      border-top-right-radius: 0.375rem;
      /* same as input */
      border-bottom-right-radius: 0.375rem;
    }

    .input-group .btn#togglePassword:hover {
      background: #e2e8f0;
      /* slightly darker on hover */
      color: #2563eb;
      /* blue accent on hover */
    }

    .input-group .btn#togglePassword:focus {
      box-shadow: none;
    }

    /* Adjust input field rounded corners */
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
        <h1 class="welcome-title">Warmly Welcome To Liverpool Logistics</h1>
        <p>Liverpool Logistics delivers trusted freight, warehousing and supply chain solutions across the UK.</p>
        <p>Login to manage shipments and track deliveries.</p>
      </div>

      <!-- RIGHT -->
      <div class="auth-right">
        <h3>User Login</h3>

        <?php if ($error != ""): ?>
          <div id="topMsg" class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">

          <!-- EMAIL -->
          <div class="mb-3">
            <label class="form-label">Email</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope"></i></span>
              <input type="email" name="email" class="form-control" required>
            </div>
          </div>

          <!-- PASSWORD -->
          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input type="password" id="password" name="password" class="form-control" required>
              <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                <i class="bi bi-eye-slash"></i>
              </button>
            </div>
          </div>


          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox">
            <label class="form-check-label">Remember me</label>
          </div>

          <button type="submit" class="btn btn-primary w-100">Sign In</button>

          <p class="text-center mt-3">
            No account? <a href="go-register.php">Register</a>
          </p>
        </form>
      </div>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const passField = document.getElementById("password");
      const toggleBtn = document.getElementById("togglePassword");

      toggleBtn.addEventListener("click", function() {
        if (passField.type === "password") {
          passField.type = "text";
          this.querySelector("i").classList.replace("bi-eye-slash", "bi-eye");
        } else {
          passField.type = "password";
          this.querySelector("i").classList.replace("bi-eye", "bi-eye-slash");
        }
      });
    });
  </script>



</body>

</html>
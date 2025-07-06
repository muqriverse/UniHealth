<?php
session_start();
if (isset($_SESSION['user'])) {
  header("Location: dashboard.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome to UniHealth</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
      min-height: 100vh;
      display: flex;
      align-items: center;
    }
    .hero-section {
      text-align: center;
      padding: 60px 20px;
    }
    .hero-img {
      max-width: 300px;
    }
    .btn-cta {
      font-size: 1.1rem;
      padding: 10px 30px;
      border-radius: 50px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="hero-section">
      <img src="https://cdn-icons-png.flaticon.com/512/3109/3109699.png" class="hero-img mb-4" alt="Health Icon">
      <h1 class="text-primary fw-bold">Welcome to <span class="text-dark">UniHealth</span></h1>
      <p class="lead text-secondary mb-4">Your personal health appointment and records portal for campus life.</p>

      <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="login.php" class="btn btn-primary btn-cta">Login</a>
        <a href="register.php" class="btn btn-outline-primary btn-cta">Register</a>
      </div>

      <div class="mt-5 text-muted small">
        <p>Built for students, managed by health professionals. ❤️</p>
      </div>
    </div>
  </div>
</body>
</html>

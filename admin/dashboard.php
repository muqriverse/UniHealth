<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$admin = $_SESSION['admin'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | UniHealth</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../style.css">
  <style>
    body {
      background: linear-gradient(135deg, #f0f9ff, #dbeafe);
      min-height: 100vh;
      padding-top: 60px;
    }
    .card-link {
      text-decoration: none;
      color: inherit;
    }
    .admin-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body>
  <div class="container text-center">
    <h2 class="mb-4 text-primary">Welcome, Admin <?php echo htmlspecialchars($admin['username']); ?> 👋</h2>

    <div class="row g-4 justify-content-center">
      <div class="col-md-4">
        <a href="view_appointment.php" class="card card-link shadow p-4 admin-card">
          <h4 class="text-primary">📅 View Appointments</h4>
          <p class="text-muted mb-0">Check all student appointments</p>
        </a>
      </div>
      <div class="col-md-4">
        <a href="view_health.php" class="card card-link shadow p-4 admin-card">
          <h4 class="text-primary">🩺 Health Records</h4>
          <p class="text-muted mb-0">View student health reports</p>
        </a>
      </div>
      <div class="col-md-4">
        <a href="../admin/login.php" class="card card-link shadow p-4 admin-card bg-danger text-white">
          <h4>🚪 Logout</h4>
          <p class="mb-0">End admin session</p>
        </a>
      </div>
    </div>
  </div>
</body>
</html>

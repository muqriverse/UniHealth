<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

$user = $_SESSION['user'];
$user_id = $user['id'];

// Initialize variables
$appointments = [];
$health_records = [];
$appointments_error = '';
$health_records_error = '';

// Fetch appointments with error handling
try {
    $stmt1 = $conn->prepare("SELECT * FROM appointments WHERE user_id = ? ORDER BY appointment_date DESC");
    $stmt1->bind_param("i", $user_id);
    $stmt1->execute();
    $appointments = $stmt1->get_result();
} catch (mysqli_sql_exception $e) {
    $appointments_error = "Appointments service is currently unavailable";
}

// Fetch health records with error handling
try {
    $stmt2 = $conn->prepare("SELECT * FROM health_records WHERE user_id = ? ORDER BY recorded_at DESC");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();
    $health_records = $stmt2->get_result();
} catch (mysqli_sql_exception $e) {
    $health_records_error = "Health records service is currently unavailable";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard | UniHealth</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">
<div class="container">
  <div class="dashboard-welcome">
    <h2><i class="bi bi-person-circle"></i> Welcome, <?= htmlspecialchars($user['full_name']) ?></h2>
    <p class="mb-0">Student Health Dashboard</p>
  </div>

  <!-- Appointments Section -->
  <div class="dashboard-card">
    <h4 class="dashboard-section-title"><i class="bi bi-calendar-check"></i> Your Appointments</h4>
    
    <?php if (!empty($appointments_error)): ?>
      <div class="alert alert-warning"><?= $appointments_error ?></div>
    <?php elseif ($appointments->num_rows > 0): ?>
      <table class="dashboard-table">
        <thead>
          <tr>
            <th>Date</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Submitted</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($a = $appointments->fetch_assoc()): ?>
          <tr>
            <td><?= date('d M Y, h:i A', strtotime($a['appointment_date'])) ?></td>
            <td><?= htmlspecialchars($a['reason']) ?></td>
            <td><span class="badge bg-<?= $a['status'] === 'approved' ? 'success' : 'warning' ?>">
              <?= ucfirst($a['status']) ?>
            </span></td>
            <td><?= date('d M Y', strtotime($a['created_at'])) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="text-muted">You have no appointments yet.</p>
    <?php endif; ?>
  </div>

  <!-- Health Records Section -->
  <div class="dashboard-card">
    <h4 class="dashboard-section-title"><i class="bi bi-heart-pulse"></i> Your Health Reports</h4>
    
    <?php if (!empty($health_records_error)): ?>
      <div class="alert alert-warning"><?= $health_records_error ?></div>
    <?php elseif ($health_records->num_rows > 0): ?>
      <table class="dashboard-table">
        <thead>
          <tr>
            <th>Condition</th>
            <th>Notes</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($h = $health_records->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($h['condition']) ?></td>
            <td><?= htmlspecialchars($h['notes']) ?></td>
            <td><?= date('d M Y', strtotime($h['recorded_at'])) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="text-muted">You have not submitted any health reports yet.</p>
    <?php endif; ?>
  </div>

  <!-- Action Buttons -->
  <div class="dashboard-actions">
    <a href="submit_health.php" class="btn btn-success">
      <i class="bi bi-plus-circle"></i> New Health Report
    </a>
    <a href="appointment.php" class="btn btn-primary">
      <i class="bi bi-calendar-plus"></i> Book Appointment
    </a>
    <a href="logout.php" class="btn btn-outline-secondary ms-auto">
      <i class="bi bi-box-arrow-right"></i> Logout
    </a>
  </div>
</div>
</body>
</html>
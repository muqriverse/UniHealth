<?php
session_start();
include 'connect.php';

// Validate session and user data
function validateUserSession() {
    if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }
    
    $required_keys = ['id', 'full_name'];
    foreach ($required_keys as $key) {
        if (!isset($_SESSION['user'][$key])) {
            header("Location: login.php");
            exit;
        }
    }
    
    return true;
}

// Check if user is properly logged in
validateUserSession();

$user = $_SESSION['user'];
$user_id = $user['id'];

// Initialize variables
$appointments = [];
$health_records = [];
$appointments_error = '';
$health_records_error = '';
$user_full_name = htmlspecialchars($user['full_name'] ?? 'User');
$appointments_count = 0;
$health_records_count = 0;

// Fetch appointments with error handling
try {
    $stmt1 = $conn->prepare("SELECT * FROM appointments WHERE user_id = ? ORDER BY appointment_date DESC");
    if ($stmt1) {
        $stmt1->bind_param("i", $user_id);
        $stmt1->execute();
        $appointments = $stmt1->get_result();
        $appointments_count = $appointments->num_rows;
        $stmt1->close();
    } else {
        throw new Exception("Failed to prepare appointments statement");
    }
} catch (Exception $e) {
    $appointments_error = "Appointments service is currently unavailable";
    error_log("Appointments error: " . $e->getMessage());
}

// Fetch health records with error handling
try {
    $stmt2 = $conn->prepare("SELECT * FROM health_records WHERE user_id = ? ORDER BY recorded_at DESC");
    if ($stmt2) {
        $stmt2->bind_param("i", $user_id);
        $stmt2->execute();
        $health_records = $stmt2->get_result();
        $health_records_count = $health_records->num_rows;
        $stmt2->close();
    } else {
        throw new Exception("Failed to prepare health records statement");
    }
} catch (Exception $e) {
    $health_records_error = "Health records service is currently unavailable";
    error_log("Health records error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Dashboard | UniHealth</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <style>
    :root {
      --primary: #4361ee;
      --primary-dark: #3a0ca3;
      --danger: #f72585;
      --success: #4cc9f0;
      --warning: #f8961e;
    }
    
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
    }
    
    .dashboard-header {
      background: white;
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }
    
    .stat-card {
      background: white;
      border-radius: 10px;
      padding: 15px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
      transition: all 0.3s ease;
    }
    
    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 12px rgba(0,0,0,0.1);
    }
    
    .dashboard-card {
      background: white;
      border-radius: 15px;
      padding: 0;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      overflow: hidden;
      margin-bottom: 30px;
    }
    
    .card-header {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .timeline-item {
      padding: 15px 20px;
      border-bottom: 1px solid #eee;
      position: relative;
    }
    
    .timeline-marker {
      position: absolute;
      left: 20px;
      top: 20px;
      width: 12px;
      height: 12px;
      border-radius: 50%;
    }
    
    .timeline-marker.approved { background: var(--success); }
    .timeline-marker.cancelled { background: var(--danger); }
    .timeline-marker.pending { background: var(--warning); }
    
    .timeline-content {
      margin-left: 30px;
    }
    
    .timeline-status {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 3px 10px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 600;
    }
    
    .timeline-status.approved {
      background: rgba(76, 201, 240, 0.1);
      color: var(--success);
    }
    
    .timeline-status.cancelled {
      background: rgba(247, 37, 133, 0.1);
      color: var(--danger);
    }
    
    .timeline-status.pending {
      background: rgba(248, 150, 30, 0.1);
      color: var(--warning);
    }
    
    .empty-state {
      text-align: center;
      padding: 40px 20px;
    }
    
    .empty-state i {
      font-size: 50px;
      color: #ddd;
      margin-bottom: 15px;
    }
    
    .action-buttons {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      padding: 20px;
    }
    
    .action-btn {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 20px 15px;
      border-radius: 10px;
      color: white;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    
    .action-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    .btn-primary { background: var(--primary); }
    .btn-success { background: var(--success); }
    .btn-danger { background: var(--danger); }
    
    @media (max-width: 768px) {
      .dashboard-grid {
        display: block;
      }
      
      .action-buttons {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body class="dashboard-body">
  <div class="container py-4">
    <div class="dashboard-header">
      <div class="d-flex justify-content-between align-items-center">
        <div>
          <h2>Welcome back, <?= $user_full_name ?></h2>
          <p class="text-muted mb-0">Here's your health overview</p>
        </div>
        <div class="d-flex gap-3">
          <div class="stat-card">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-heart-pulse text-primary"></i>
              <span><?= $health_records_count ?> Health Records</span>
            </div>
          </div>
          <div class="stat-card">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-calendar-check text-primary"></i>
              <span><?= $appointments_count ?> Appointments</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-8">
        <div class="dashboard-card">
          <div class="card-header">
            <h4 class="mb-0"><i class="bi bi-calendar-check me-2"></i> Your Appointments</h4>
            <a href="appointment.php" class="btn btn-sm btn-light">Book New</a>
          </div>
          
          <?php if (!empty($appointments_error)): ?>
            <div class="alert alert-warning m-3"><?= $appointments_error ?></div>
          <?php elseif ($appointments_count > 0): ?>
            <div>
              <?php while ($a = $appointments->fetch_assoc()): ?>
              <div class="timeline-item">
                <div class="timeline-marker <?= $a['status'] ?>"></div>
                <div class="timeline-content">
                  <div class="d-flex justify-content-between">
                    <div>
                      <div class="text-muted small"><?= date('d M Y, h:i A', strtotime($a['appointment_date'])) ?></div>
                      <h5 class="mb-1"><?= htmlspecialchars($a['reason']) ?></h5>
                    </div>
                    <div class="timeline-status <?= $a['status'] ?>">
                      <?php if($a['status'] === 'approved'): ?>
                        <i class="bi bi-check-circle"></i>
                      <?php elseif($a['status'] === 'cancelled'): ?>
                        <i class="bi bi-x-circle"></i>
                      <?php else: ?>
                        <i class="bi bi-hourglass"></i>
                      <?php endif; ?>
                      <?= ucfirst($a['status']) ?>
                    </div>
                  </div>
                  <div class="d-flex justify-content-between mt-2">
                    <small class="text-muted">Submitted on <?= date('d M Y', strtotime($a['created_at'])) ?></small>
                  </div>
                </div>
              </div>
              <?php endwhile; ?>
            </div>
          <?php else: ?>
            <div class="empty-state">
              <i class="bi bi-calendar-x"></i>
              <h5 class="mt-3">No appointments scheduled</h5>
              <p class="text-muted">Your upcoming appointments will appear here</p>
              <a href="appointment.php" class="btn btn-primary mt-2">
                <i class="bi bi-calendar-plus"></i> Book Your First Appointment
              </a>
            </div>
          <?php endif; ?>
        </div>
      </div>
      
      <div class="col-lg-4">
        <div class="dashboard-card">
          <div class="card-header">
            <h4 class="mb-0"><i class="bi bi-heart-pulse me-2"></i> Health Reports</h4>
            <a href="submit_health.php" class="btn btn-sm btn-light">Add New</a>
          </div>
          
          <?php if (!empty($health_records_error)): ?>
            <div class="alert alert-warning m-3"><?= $health_records_error ?></div>
          <?php elseif ($health_records_count > 0): ?>
            <div class="p-3">
              <?php while ($h = $health_records->fetch_assoc()): ?>
              <div class="card mb-3">
                <div class="card-body">
                  <h5 class="card-title"><?= htmlspecialchars($h['condition']) ?></h5>
                  <p class="card-text"><?= htmlspecialchars($h['notes']) ?></p>
                  <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                      <i class="bi bi-clock"></i> <?= date('d M Y', strtotime($h['recorded_at'])) ?>
                    </small>
                  </div>
                </div>
              </div>
              <?php endwhile; ?>
            </div>
          <?php else: ?>
            <div class="empty-state">
              <i class="bi bi-file-medical"></i>
              <h5 class="mt-3">No health records found</h5>
              <p class="text-muted">Your health reports will appear here once submitted</p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="dashboard-card mt-4">
      <div class="card-header">
        <h4 class="mb-0"><i class="bi bi-lightning-charge me-2"></i> Quick Actions</h4>
      </div>
      <div class="action-buttons">
        <a href="submit_health.php" class="action-btn btn-success">
          <i class="bi bi-plus-circle fs-4"></i>
          <span>New Health Report</span>
        </a>
        <a href="appointment.php" class="action-btn btn-primary">
          <i class="bi bi-calendar-plus fs-4"></i>
          <span>Book Appointment</span>
        </a>
        <a href="logout.php" class="action-btn btn-danger">
          <i class="bi bi-box-arrow-right fs-4"></i>
          <span>Logout</span>
        </a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
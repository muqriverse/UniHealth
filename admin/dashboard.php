<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$admin = $_SESSION['admin'];

// Get counts for dashboard stats
$appointment_count = $conn->query("SELECT COUNT(*) FROM appointments")->fetch_row()[0];
$health_records_count = $conn->query("SELECT COUNT(*) FROM health_records")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | UniHealth</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../style.css">
  <style>
    :root {
      --primary: #6c5ce7;
      --primary-dark: #5649c0;
      --primary-light: #a29bfe;
      --secondary: #fd79a8;
      --success: #00b894;
      --warning: #fdcb6e;
      --danger: #d63031;
      --light: #f8f9fa;
      --dark: #2d3436;
    }
    
    body {
      background: linear-gradient(135deg, #f9f9ff, #f1f3ff);
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
    }
    
    /* Navigation Bar */
    .admin-navbar {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
      padding: 0.75rem 2rem;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1030;
    }
    
    .nav-user-menu {
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    
    .nav-user-avatar {
      width: 40px;
      height: 40px;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      box-shadow: 0 2px 8px rgba(108, 92, 231, 0.3);
    }
    
    .glass-card {
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-radius: 16px;
      border: 1px solid rgba(255, 255, 255, 0.3);
      box-shadow: 0 8px 32px rgba(31, 38, 135, 0.1);
      transition: all 0.3s ease;
      overflow: hidden;
    }
    
    .glass-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 40px rgba(31, 38, 135, 0.2);
    }
    
    .dashboard-header {
      position: relative;
      z-index: 2;
      margin-top: 80px;
    }
    
    .user-avatar {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 2rem;
      font-weight: bold;
      box-shadow: 0 4px 15px rgba(108, 92, 231, 0.3);
    }
    
    .stat-badge {
      position: absolute;
      top: -10px;
      right: -10px;
      background: var(--secondary);
      color: white;
      border-radius: 50%;
      width: 28px;
      height: 28px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.75rem;
      font-weight: bold;
      box-shadow: 0 2px 8px rgba(253, 121, 168, 0.3);
    }
    
    .bg-blob {
      position: fixed;
      width: 500px;
      height: 500px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(108,92,231,0.1) 0%, rgba(108,92,231,0) 70%);
      z-index: -1;
      animation: float 15s infinite ease-in-out;
    }
    
    .bg-blob-1 {
      top: -150px;
      right: -150px;
      animation-delay: 0s;
    }
    
    .bg-blob-2 {
      bottom: -150px;
      left: -150px;
      animation-delay: 5s;
    }
    
    @keyframes float {
      0% { transform: translate(0, 0) rotate(0deg); }
      50% { transform: translate(20px, 20px) rotate(5deg); }
      100% { transform: translate(0, 0) rotate(0deg); }
    }
    
    .pulse {
      animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
      0% { box-shadow: 0 0 0 0 rgba(108, 92, 231, 0.4); }
      70% { box-shadow: 0 0 0 15px rgba(108, 92, 231, 0); }
      100% { box-shadow: 0 0 0 0 rgba(108, 92, 231, 0); }
    }
    
    .logout-btn {
      transition: all 0.3s ease;
      border-radius: 8px;
      padding: 0.35rem 0.75rem;
    }
    
    .logout-btn:hover {
      background: rgba(214, 48, 49, 0.1);
    }
  </style>
</head>
<body>
  <!-- Background elements -->
  <div class="bg-blob bg-blob-1"></div>
  <div class="bg-blob bg-blob-2"></div>
  
  <!-- Navigation Bar -->
  <nav class="admin-navbar navbar navbar-expand">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold text-primary" href="#">
        <i class="fas fa-heartbeat me-2"></i>UniHealth Admin
      </a>
      <div class="nav-user-menu ms-auto">
        <div class="nav-user-avatar pulse">
          <?php echo strtoupper(substr($admin['username'], 0, 1)); ?>
        </div>
        <div class="d-none d-md-block">
          <span class="fw-bold"><?php echo htmlspecialchars($admin['username']); ?></span>
        </div>
        <a href="../admin/login.php" class="logout-btn text-danger ms-2">
          <i class="fas fa-sign-out-alt me-1"></i>
          <span class="d-none d-lg-inline">Logout</span>
        </a>
      </div>
    </div>
  </nav>
  
  <div class="container py-4">
    <!-- Dashboard Header -->
    <div class="dashboard-header mb-5 animate__animated animate__fadeIn">
      <div class="text-center">
        <div class="user-avatar pulse mx-auto mb-3">
          <?php echo strtoupper(substr($admin['username'], 0, 1)); ?>
        </div>
        <h2 class="mb-1 fw-bold text-dark">Welcome back, <?php echo htmlspecialchars($admin['username']); ?></h2>
        <p class="text-muted">Admin Dashboard</p>
      </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="row mb-4 animate__animated animate__fadeIn animate__delay-1s">
      <div class="col-md-6">
        <div class="glass-card p-4 h-100">
          <div class="d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
              <i class="fas fa-calendar-check text-primary fs-3"></i>
            </div>
            <div>
              <h5 class="mb-0 fw-bold">Appointments</h5>
              <p class="mb-0 text-muted">Total scheduled</p>
            </div>
            <div class="ms-auto">
              <h3 class="mb-0 fw-bold"><?php echo $appointment_count; ?></h3>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="glass-card p-4 h-100">
          <div class="d-flex align-items-center">
            <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
              <i class="fas fa-heartbeat text-success fs-3"></i>
            </div>
            <div>
              <h5 class="mb-0 fw-bold">Health Records</h5>
              <p class="mb-0 text-muted">Total records</p>
            </div>
            <div class="ms-auto">
              <h3 class="mb-0 fw-bold"><?php echo $health_records_count; ?></h3>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Main Dashboard Content -->
    <div class="row animate__animated animate__fadeIn animate__delay-2s">
      <div class="col-12">
        <div class="glass-card p-4 h-100">
          <h4 class="fw-bold mb-4 d-flex align-items-center">
            <i class="fas fa-rocket me-2 text-primary"></i> Quick Actions
          </h4>
          
          <div class="row g-3">
            <div class="col-md-6">
              <a href="view_appointment.php" class="glass-card p-4 d-block text-decoration-none">
                <div class="d-flex align-items-center">
                  <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="fas fa-calendar text-primary fs-4"></i>
                  </div>
                  <div>
                    <h5 class="mb-0 fw-bold text-dark">View Appointments</h5>
                    <p class="mb-0 text-muted small">Manage student bookings</p>
                  </div>
                </div>
              </a>
            </div>
            
            <div class="col-md-6">
              <a href="view_health.php" class="glass-card p-4 d-block text-decoration-none">
                <div class="d-flex align-items-center">
                  <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                    <i class="fas fa-file-medical text-success fs-4"></i>
                  </div>
                  <div>
                    <h5 class="mb-0 fw-bold text-dark">Health Records</h5>
                    <p class="mb-0 text-muted small">View medical reports</p>
                  </div>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Footer -->
    <div class="mt-5 text-center text-muted small animate__animated animate__fadeIn animate__delay-3s">
      <p class="mb-0">UniHealth Admin Dashboard v2.0</p>
      <p class="mb-0">© <?php echo date('Y'); ?> All Rights Reserved</p>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Add animation to cards on hover
    document.querySelectorAll('.glass-card').forEach(card => {
      card.addEventListener('mouseenter', () => {
        card.style.transform = 'translateY(-8px)';
        card.style.boxShadow = '0 12px 40px rgba(31, 38, 135, 0.2)';
      });
      
      card.addEventListener('mouseleave', () => {
        card.style.transform = '';
        card.style.boxShadow = '';
      });
    });
  </script>
</body>
</html>
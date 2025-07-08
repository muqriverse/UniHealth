<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

// Handle success/error messages (unchanged)
$success = $error = '';
if (isset($_GET['success']) && $_GET['success'] === 'deleted') {
    $success = "✅ Health record deleted successfully.";
}
if (isset($_GET['error'])) {
    $error = "❌ Failed to delete record. Error: " . htmlspecialchars($_GET['error']);
}

// Original database query (unchanged)
$sql = "SELECT h.id, u.full_name, h.`condition`, h.notes, h.recorded_at 
        FROM health_records h
        JOIN users u ON h.user_id = u.id
        ORDER BY h.recorded_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Health Records | UniHealth</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <style>
    :root {
      --primary: #4361ee;
      --primary-dark: #3a0ca3;
      --primary-light: #4895ef;
      --secondary: #7209b7;
      --success: #4cc9f0;
      --warning: #f8961e;
      --danger: #f72585;
      --light: #f8f9fa;
      --dark: #212529;
      --border-radius: 16px;
      --border-radius-sm: 8px;
      --shadow-sm: 0 2px 8px rgba(0,0,0,0.1);
      --shadow-md: 0 4px 12px rgba(0,0,0,0.15);
      --shadow-lg: 0 10px 25px rgba(0,0,0,0.2);
      --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    body {
      font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: #f9f9fb;
      color: var(--dark);
      min-height: 100vh;
    }

    .health-container {
      max-width: 1400px;
      padding: 2rem;
    }

    /* Header styles */
    .health-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid rgba(0,0,0,0.1);
    }

    .health-header h2 {
      font-weight: 600;
      color: var(--primary-dark);
      margin: 0;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .back-btn {
      border-radius: 50px;
      padding: 0.5rem 1.25rem;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      transition: var(--transition);
    }

    .back-btn:hover {
      background: rgba(67, 97, 238, 0.1);
      transform: translateY(-2px);
    }

    /* Table styles */
    .health-table-container {
      background: white;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow-sm);
      overflow: hidden;
    }

    .health-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
    }

    .health-table thead th {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
      padding: 1rem;
      font-weight: 500;
      position: sticky;
      top: 0;
    }

    .health-table tbody tr {
      transition: var(--transition);
    }

    .health-table tbody tr:hover {
      background-color: rgba(67, 97, 238, 0.05);
    }

    .health-table td {
      padding: 1rem;
      vertical-align: middle;
      border-bottom: 1px solid rgba(0,0,0,0.05);
    }

    /* Notes cell */
    .notes-cell {
      max-width: 300px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      cursor: pointer;
      position: relative;
    }

    .notes-cell:hover::after {
      content: attr(data-fulltext);
      position: absolute;
      left: 0;
      top: 100%;
      background: white;
      padding: 0.75rem 1rem;
      border-radius: var(--border-radius-sm);
      box-shadow: var(--shadow-md);
      z-index: 10;
      white-space: normal;
      width: 300px;
    }

    /* Action buttons */
    .action-btns {
      display: flex;
      gap: 0.5rem;
    }

    .action-btn {
      padding: 0.375rem 0.75rem;
      font-size: 0.875rem;
      border-radius: var(--border-radius-sm);
      display: flex;
      align-items: center;
      gap: 0.375rem;
      transition: var(--transition);
    }

    .action-btn:hover {
      transform: translateY(-2px);
      box-shadow: var(--shadow-sm);
    }

    /* Status badges */
    .condition-badge {
      padding: 0.25rem 0.75rem;
      border-radius: 50px;
      font-size: 0.75rem;
      font-weight: 600;
      background: rgba(67, 97, 238, 0.1);
      color: var(--primary);
    }

    /* Alert styles */
    .alert-message {
      border-radius: var(--border-radius-sm);
      border-left: 4px solid;
    }

    .alert-success {
      border-left-color: var(--success);
    }

    .alert-danger {
      border-left-color: var(--danger);
    }

    /* Floating action button */
    .fab {
      position: fixed;
      bottom: 2rem;
      right: 2rem;
      width: 56px;
      height: 56px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      box-shadow: var(--shadow-md);
      transition: var(--transition);
      z-index: 10;
    }

    .fab:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: var(--shadow-lg);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .health-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
      }
      
      .health-table-container {
        overflow-x: auto;
      }
      
      .action-btns {
        flex-direction: column;
      }
      
      .notes-cell:hover::after {
        display: none;
      }
    }
  </style>
</head>
<body>
  <div class="health-container">
    <div class="health-header animate__animated animate__fadeIn">
      <h2><i class="bi bi-heart-pulse"></i> Student Health Records</h2>
      <a href="dashboard.php" class="btn btn-outline-primary back-btn">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
      </a>
    </div>

    <?php if ($success): ?>
      <div class="alert alert-success alert-message mb-4 animate__animated animate__fadeIn">
        <?= $success ?>
      </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
      <div class="alert alert-danger alert-message mb-4 animate__animated animate__fadeIn">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>
      <div class="health-table-container animate__animated animate__fadeInUp">
        <table class="health-table">
          <thead>
            <tr>
              <th>Student Name</th>
              <th>Condition</th>
              <th>Notes</th>
              <th>Date Recorded</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr class="animate__animated animate__fadeIn">
              <td><?= htmlspecialchars($row['full_name']) ?></td>
              <td><span class="condition-badge"><?= htmlspecialchars($row['condition']) ?></span></td>
              <td class="notes-cell" data-fulltext="<?= htmlspecialchars($row['notes']) ?>">
                <?= htmlspecialchars($row['notes']) ?>
              </td>
              <td>
                <i class="bi bi-calendar3 me-1 text-muted"></i>
                <?= date('d M Y', strtotime($row['recorded_at'])) ?>
              </td>
              <td class="action-btns">
                <a href="edit_health.php?id=<?= $row['id'] ?>" class="btn btn-warning action-btn">
                  <i class="bi bi-pencil"></i> Edit
                </a>
                <button class="btn btn-danger action-btn delete-health-btn" data-id="<?= $row['id'] ?>">
                  <i class="bi bi-trash"></i> Delete
                </button>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="alert alert-info animate__animated animate__fadeIn">
        <i class="bi bi-info-circle me-2"></i> No health records found.
      </div>
    <?php endif; ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    // Delete confirmation dialog
    document.querySelectorAll('.delete-health-btn').forEach(button => {
      button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        
        Swal.fire({
          title: 'Confirm Deletion',
          text: 'Are you sure you want to delete this health record?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Delete',
          cancelButtonText: 'Cancel',
          reverseButtons: true
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = 'delete_health.php?id=' + id;
          }
        });
      });
    });

    // Show full notes on mobile
    document.querySelectorAll('.notes-cell').forEach(cell => {
      cell.addEventListener('click', function() {
        if (window.innerWidth <= 768) {
          Swal.fire({
            title: 'Full Notes',
            text: this.getAttribute('data-fulltext'),
            confirmButtonText: 'Close'
          });
        }
      });
    });
  </script>
</body>
</html>
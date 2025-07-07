<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
$success = $error = '';
if (isset($_GET['success']) && $_GET['success'] === 'deleted') {
    $success = "✅ Health record deleted successfully.";
}
if (isset($_GET['error'])) {
    $error = "❌ Failed to delete record. Error: " . htmlspecialchars($_GET['error']);
}
// Pagination
$per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $per_page;

// Search functionality
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

// Base query
$sql = "SELECT a.id, u.full_name, a.appointment_date, a.reason, a.status, a.created_at 
        FROM appointments a
        JOIN users u ON a.user_id = u.id";

// Add filters
$where = [];
if ($search) {
    $where[] = "(u.full_name LIKE '%$search%' OR a.reason LIKE '%$search%')";
}
if ($status_filter && in_array($status_filter, ['pending', 'approved', 'cancelled'])) {
    $where[] = "a.status = '$status_filter'";
}

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

// Complete query
$sql .= " ORDER BY a.appointment_date DESC LIMIT $per_page OFFSET $offset";

$result = $conn->query($sql);
$total_appointments = $conn->query("SELECT COUNT(*) FROM appointments")->fetch_row()[0];
$total_pages = ceil($total_appointments / $per_page);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Appointments | UniHealth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../admin/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
            --border-radius: 12px;
            --border-radius-sm: 8px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.08);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 15px rgba(0,0,0,0.1);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f5f7fa;
            color: #2d3748;
        }

        .admin-view-appointments {
            background-color: #f5f7fa;
        }

        .container {
            max-width: 1400px;
            padding: 2rem 1.5rem;
        }

        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .card:hover {
            box-shadow: var(--shadow-lg);
        }

        .appointment-table {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .appointment-table thead {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
        }

        .appointment-table th {
            padding: 1rem 1.5rem;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        .appointment-table td {
            padding: 1.25rem 1.5rem;
            vertical-align: middle;
            border-top: 1px solid #f1f5f9;
        }

        .appointment-table tr:last-child td {
            border-bottom: none;
        }

        .badge {
            padding: 0.5rem 0.75rem;
            font-weight: 500;
            border-radius: 50px;
            font-size: 0.75rem;
        }

        .badge.bg-success {
            background-color: rgba(74, 222, 128, 0.1) !important;
            color: #16a34a !important;
        }

        .badge.bg-warning {
            background-color: rgba(251, 191, 36, 0.1) !important;
            color: #d97706 !important;
        }

        .badge.bg-secondary {
            background-color: rgba(156, 163, 175, 0.1) !important;
            color: #4b5563 !important;
        }

        .btn-outline-primary {
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-outline-primary:hover {
            background-color: var(--primary);
            color: white;
        }

        .page-item.active .page-link {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .page-link {
            color: var(--primary);
        }

        .search-box {
            position: relative;
        }

        .search-box .form-control {
            padding-left: 2.5rem;
            border-radius: var(--border-radius);
        }

        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .empty-state {
            padding: 3rem;
            text-align: center;
            color: #64748b;
        }

        .empty-state i {
            font-size: 3rem;
            color: #e2e8f0;
            margin-bottom: 1rem;
        }

        .status-filter .form-select {
            border-radius: var(--border-radius);
        }

        .action-btn {
            transition: var(--transition);
        }

        .action-btn:hover {
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 0.35rem 0.75rem;
            font-size: 0.85rem;
        }

        .text-truncate {
            max-width: 250px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .appointment-table td, 
            .appointment-table th {
                padding: 0.75rem;
            }
            
            .d-flex {
                flex-direction: column;
                gap: 1rem;
            }
            
            .ms-auto {
                margin-left: 0 !important;
            }
        }
    </style>
</head>
<body class="admin-view-appointments">
    <div class="container py-3">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 fw-bold mb-0 text-gray-800">
                    <i class="bi bi-calendar-check me-2 text-primary"></i> Student Appointments
                </h2>
                <p class="text-muted small mb-0">Manage all student appointment requests</p>
            </div>
            <a href="dashboard.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
            </a>
        </div>

        <!-- Alerts -->
        <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $success ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php endif; ?>

        <!-- Search and Filter Card -->
        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-body p-3">
                <form method="get" class="row g-3 align-items-center">
                    <div class="col-md-5 search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" class="form-control border-0 shadow-sm" 
                               placeholder="Search by student name or reason..." 
                               value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <div class="col-md-3 status-filter">
                        <select name="status" class="form-select border-0 shadow-sm">
                            <option value="">All Statuses</option>
                            <option value="pending" <?= $status_filter === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="approved" <?= $status_filter === 'approved' ? 'selected' : '' ?>>Approved</option>
                            <option value="cancelled" <?= $status_filter === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 shadow-sm">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                    </div>
                    <div class="col-md-2">
                        <a href="view_appointment.php" class="btn btn-light w-100 border shadow-sm">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Appointments Table -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Date & Time</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr class="align-middle" id="row-<?= $row['id'] ?>">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm me-3">
                                            <div class="avatar-title bg-light text-primary rounded-circle fw-bold">
                                                <?= substr(htmlspecialchars($row['full_name']), 0, 1) ?>
                                            </div>
                                        </div>
                                        <div>
                                            <h6 class="mb-0"><?= htmlspecialchars($row['full_name']) ?></h6>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="d-block fw-medium"><?= date('M j, Y', strtotime($row['appointment_date'])) ?></span>
                                    <small class="text-muted"><?= date('g:i A', strtotime($row['appointment_date'])) ?></small>
                                </td>
                                <td class="text-truncate" title="<?= htmlspecialchars($row['reason']) ?>">
                                    <?= htmlspecialchars($row['reason']) ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $row['status'] === 'approved' ? 'success' : 
                                        ($row['status'] === 'pending' ? 'warning' : 'secondary') 
                                    ?>">
                                        <i class="bi bi-<?= 
                                            $row['status'] === 'approved' ? 'check-circle' : 
                                            ($row['status'] === 'pending' ? 'clock' : 'x-circle') 
                                        ?> me-1"></i>
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?= date('M j, Y', strtotime($row['created_at'])) ?>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="edit_appointment.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill action-btn">
                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger rounded-pill action-btn delete-btn" data-id="<?= $row['id'] ?>">
                                            <i class="bi bi-trash me-1"></i> Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="bi bi-calendar-x"></i>
                                        <h5 class="mt-3">No appointments found</h5>
                                        <p class="text-muted">Try adjusting your search or filter to find what you're looking for.</p>
                                        <a href="view_appointment.php" class="btn btn-sm btn-primary mt-2">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset filters
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-pill me-1" href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&status=<?= $status_filter ?>">
                        <i class="bi bi-chevron-left"></i> Previous
                    </a>
                </li>
                
                <?php 
                // Show limited pagination links
                $start = max(1, $page - 2);
                $end = min($total_pages, $page + 2);
                
                if ($start > 1) {
                    echo '<li class="page-item"><a class="page-link" href="?page=1&search='.urlencode($search).'&status='.$status_filter.'">1</a></li>';
                    if ($start > 2) {
                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                }
                
                for ($i = $start; $i <= $end; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&status=<?= $status_filter ?>">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; 
                
                if ($end < $total_pages) {
                    if ($end < $total_pages - 1) {
                        echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                    }
                    echo '<li class="page-item"><a class="page-link" href="?page='.$total_pages.'&search='.urlencode($search).'&status='.$status_filter.'">'.$total_pages.'</a></li>';
                }
                ?>
                
                <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                    <a class="page-link rounded-pill ms-1" href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&status=<?= $status_filter ?>">
                        Next <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
          // Delete button functionality - improved version
          const deleteButtons = document.querySelectorAll('.delete-btn');
          
          deleteButtons.forEach(button => {
              button.addEventListener('click', function(e) {
                  e.preventDefault();
                  const id = this.getAttribute('data-id');
                  
                  Swal.fire({
                      title: 'Are you sure?',
                      text: "You won't be able to revert this!",
                      icon: 'warning',
                      showCancelButton: true,
                      confirmButtonColor: '#3085d6',
                      cancelButtonColor: '#d33',
                      confirmButtonText: 'Yes, delete it!',
                      cancelButtonText: 'Cancel',
                      reverseButtons: true
                  }).then((result) => {
                      if (result.isConfirmed) {
                          // Redirect to delete script with the ID
                          window.location.href = `delete_appointment.php?id=${id}`;
                      }
                  });
              });
          });
      });
      </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
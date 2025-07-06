<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

// Handle success/error messages
$success = $error = '';
if (isset($_GET['success']) && $_GET['success'] === 'deleted') {
    $success = "✅ Health record deleted successfully.";
}
if (isset($_GET['error'])) {
    $error = "❌ Failed to delete record. Error: " . htmlspecialchars($_GET['error']);
}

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
  <link rel="stylesheet" href="../style.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <div class="container health-records-container">
    <div class="health-header">
      <h2 class="text-primary mb-0"><i class="bi bi-heart-pulse"></i> Student Health Records</h2>
      <a href="dashboard.php" class="btn btn-outline-primary rounded-btn">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
      </a>
    </div>

    <?php if ($success): ?>
      <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>
    <div class="table-responsive">
      <table class="table health-table">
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
          <tr>
            <td><?= htmlspecialchars($row['full_name']) ?></td>
            <td><?= htmlspecialchars($row['condition']) ?></td>
            <td class="notes-cell" title="<?= htmlspecialchars($row['notes']) ?>">
              <?= htmlspecialchars($row['notes']) ?>
            </td>
            <td><?= date('d M Y', strtotime($row['recorded_at'])) ?></td>
            <td class="action-btns">
              <a href="edit_health.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil"></i> Edit
              </a>
              <button class="btn btn-danger btn-sm delete-health-btn" data-id="<?= $row['id'] ?>">
                <i class="bi bi-trash"></i> Delete
              </button>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
      <div class="alert alert-info">No health records available.</div>
    <?php endif; ?>
  </div>

  <script>
    document.querySelectorAll('.delete-health-btn').forEach(button => {
      button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        
        Swal.fire({
          title: 'Are you sure?',
          text: 'This health record will be deleted permanently.',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#aaa',
          confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = 'delete_health.php?id=' + id;
          }
        });
      });
    });
  </script>
</body>
</html>
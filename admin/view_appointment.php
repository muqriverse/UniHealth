<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$sql = "SELECT a.id, u.full_name, a.appointment_date, a.reason, a.created_at 
        FROM appointments a
        JOIN users u ON a.user_id = u.id
        ORDER BY a.appointment_date DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - View Appointments</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="text-primary mb-0"><i class="bi bi-calendar-check"></i> Student Appointments</h2>
      <a href="dashboard.php" class="btn btn-outline-primary">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
      </a>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-hover bg-white shadow-sm">
        <thead class="table-primary">
          <tr>
            <th>Student</th>
            <th>Appointment Date</th>
            <th>Reason</th>
            <th>Submitted On</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="appointmentTable">
          <?php while ($row = $result->fetch_assoc()): ?>
          <tr id="row-<?= $row['id'] ?>">
            <td><?= htmlspecialchars($row['full_name']) ?></td>
            <td><?= date('M j, Y g:i A', strtotime($row['appointment_date'])) ?></td>
            <td><?= htmlspecialchars($row['reason']) ?></td>
            <td><?= date('M j, Y', strtotime($row['created_at'])) ?></td>
            <td class="text-nowrap">
              <a href="edit_appointment.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">
                <i class="bi bi-pencil-square"></i> Edit
              </a>
              <button class="btn btn-sm btn-danger delete-btn" data-id="<?= $row['id'] ?>">
                <i class="bi bi-trash"></i> Delete
              </button>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Delete button functionality
      document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
          const appointmentId = this.getAttribute('data-id');
          const row = document.getElementById(`row-${appointmentId}`);
          
          Swal.fire({
            title: 'Confirm Deletion',
            text: "Are you sure you want to delete this appointment?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true
          }).then((result) => {
            if (result.isConfirmed) {
              fetch(`delete_appointment.php?id=${appointmentId}`)
                .then(response => {
                  if (!response.ok) throw new Error('Network response was not ok');
                  return response.text();
                })
                .then(data => {
                  if (data === 'success') {
                    row.remove();
                    Swal.fire(
                      'Deleted!',
                      'The appointment has been deleted.',
                      'success'
                    );
                  } else if (data === 'not_found') {
                    throw new Error('Appointment not found');
                  } else {
                    throw new Error('Deletion failed');
                  }
                })
                .catch(error => {
                  Swal.fire(
                    'Error!',
                    `Failed to delete appointment: ${error.message}`,
                    'error'
                  );
                });
            }
          });
        });
      });
    });
  </script>
</body>
</html>
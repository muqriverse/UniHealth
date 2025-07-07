<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view_appointment.php?error=invalid_id");
    exit;
}

$id = $_GET['id'];
$error = '';

// Fetch appointment data
$stmt = $conn->prepare("SELECT * FROM appointments WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$appointment = $result->fetch_assoc();

if (!$appointment) {
    $_SESSION['error'] = "Appointment not found.";
    header("Location: view_appointment.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_date = $_POST['appointment_date'] ?? '';
    $reason = $_POST['reason'] ?? '';
    $status = $_POST['status'] ?? 'pending';

    if (empty($appointment_date) || empty($reason) || empty($status)) {
        $error = "All fields are required!";
    } else {
        $stmt = $conn->prepare("UPDATE appointments SET appointment_date = ?, reason = ?, status = ? WHERE id = ?");
        $stmt->bind_param("sssi", $appointment_date, $reason, $status, $id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Appointment updated successfully!";
            header("Location: view_appointment.php");
            exit;
        } else {
            $error = "Failed to update appointment: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h2 class="text-center mb-4 text-primary">📝 Edit Appointment</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" class="bg-white p-4 shadow rounded">
            <div class="mb-3">
                <label class="form-label">Appointment Date</label>
                <input type="datetime-local" name="appointment_date" class="form-control"
                    value="<?= htmlspecialchars(date('Y-m-d\TH:i', strtotime($appointment['appointment_date']))) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Reason</label>
                <textarea name="reason" class="form-control" rows="4" required><?= htmlspecialchars($appointment['reason']) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="pending" <?= $appointment['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="approved" <?= $appointment['status'] === 'approved' ? 'selected' : '' ?>>Approved</option>
                    <option value="cancelled" <?= $appointment['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-success me-2">
                    <i class="bi bi-check-circle"></i> Save Changes
                </button>
                <a href="view_appointment.php" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</body>
</html>

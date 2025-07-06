<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid appointment ID.";
    exit;
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointment_date = $_POST['appointment_date'];
    $reason = $_POST['reason'];

    $stmt = $conn->prepare("UPDATE appointments SET appointment_date = ?, reason = ? WHERE id = ?");
    $stmt->bind_param("ssi", $appointment_date, $reason, $id);

    if ($stmt->execute()) {
        header("Location: view_appointments.php");
        exit;
    } else {
        $error = "Failed to update appointment.";
    }
}

$stmt = $conn->prepare("SELECT * FROM appointments WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$appointment = $result->fetch_assoc();

if (!$appointment) {
    echo "Appointment not found.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Appointment</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <h2 class="text-center mb-4 text-primary">📝 Edit Appointment</h2>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" class="bg-white p-4 shadow rounded">
      <div class="mb-3">
        <label>Appointment Date</label>
        <input type="datetime-local" name="appointment_date" class="form-control"
          value="<?= date('Y-m-d\TH:i', strtotime($appointment['appointment_date'])) ?>" required>
      </div>
      <div class="mb-3">
        <label>Reason</label>
        <textarea name="reason" class="form-control" rows="4"><?= htmlspecialchars($appointment['reason']) ?></textarea>
      </div>
      <button type="submit" class="btn btn-success">Save Changes</button>
      <a href="view_appointments.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</body>
</html>

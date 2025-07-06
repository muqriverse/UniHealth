<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
include 'connect.php';

$user = $_SESSION['user'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $date = $_POST['appointment_date'];
    $reason = trim($_POST['reason']);
    $user_id = $user['id'];

    // Validate date is in the future
    if (strtotime($date) < time()) {
        $message = "❌ Appointment date must be in the future";
    } else {
        $stmt = $conn->prepare("INSERT INTO appointments (user_id, appointment_date, reason) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $date, $reason);
        
        if ($stmt->execute()) {
            $message = "✅ Appointment booked successfully!";
        } else {
            $message = "❌ Failed to book appointment: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment | UniHealth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="appointment-page">
    <nav class="navbar navbar-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </nav>

    <div class="container appointment-container py-5">
        <div class="appointment-card card shadow">
            <div class="card-body">
                <h2 class="card-title"><i class="bi bi-calendar-plus"></i> Book Appointment</h2>
                
                <?php if (!empty($message)): ?>
                    <div class="alert <?= strpos($message, '✅') !== false ? 'alert-success' : 'alert-danger' ?>">
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Appointment Date</label>
                        <input type="datetime-local" name="appointment_date" class="form-control" min="<?= date('Y-m-d\TH:i') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason for Visit</label>
                        <textarea name="reason" class="form-control" rows="4" placeholder="Please describe your symptoms or reason for appointment..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle"></i> Confirm Appointment
                    </button>
                </form>
            </div>
        </div>

        <div class="previous-appointments mt-5">
            <h3 class="section-title"><i class="bi bi-clock-history"></i> Your Appointments</h3>
            
            <?php
            $stmt = $conn->prepare("SELECT id, appointment_date, reason, status FROM appointments 
                                  WHERE user_id = ? ORDER BY appointment_date DESC");
            $stmt->bind_param("i", $user['id']);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table appointment-table">
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Reason</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= date('M j, Y g:i A', strtotime($row['appointment_date'])) ?></td>
                                <td><?= htmlspecialchars($row['reason']) ?></td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $row['status'] === 'approved' ? 'success' : 
                                        ($row['status'] === 'pending' ? 'warning' : 'secondary') 
                                    ?>">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">No previous appointments found.</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
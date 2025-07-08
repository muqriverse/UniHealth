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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">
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
            line-height: 1.6;
            color: var(--dark);
            background-color: #f9fafb;
            overflow-x: hidden;
            min-height: 100vh;
        }

        .appointment-container {
            max-width: 800px;
            margin: 2rem auto;
            position: relative;
            z-index: 1;
        }

        .appointment-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            transition: var(--transition);
            border: none;
            position: relative;
        }

        .appointment-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 8px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }

        .card-header {
            background: white;
            padding: 1.5rem;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        .card-header h2 {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 0;
        }

        .form-label {
            font-weight: 500;
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            border-radius: var(--border-radius-sm);
            padding: 0.75rem 1rem;
            border: 1px solid rgba(0,0,0,0.1);
            transition: var(--transition);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.15);
        }

        textarea.form-control {
            min-height: 120px;
        }

        .btn-save {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: var(--transition);
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-cancel {
            background: white;
            border: 1px solid var(--primary);
            color: var(--primary);
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-cancel:hover {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary-dark);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-badge.pending {
            background: rgba(248, 150, 30, 0.1);
            color: var(--warning);
        }

        .status-badge.approved {
            background: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }

        .status-badge.cancelled {
            background: rgba(247, 37, 133, 0.1);
            color: var(--danger);
        }

        .bg-decoration {
            position: fixed;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(67,97,238,0.1) 0%, rgba(67,97,238,0) 70%);
            z-index: -1;
        }

        .bg-decoration-1 {
            top: -100px;
            right: -100px;
            animation: float 15s infinite ease-in-out;
        }

        .bg-decoration-2 {
            bottom: -100px;
            left: -100px;
            animation: float 15s infinite ease-in-out reverse;
        }

        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(20px, 20px) rotate(5deg); }
            100% { transform: translate(0, 0) rotate(0deg); }
        }

        .animated-field {
            animation: fadeInUp 0.5s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .error-message {
            background: rgba(247, 37, 133, 0.1);
            border-left: 4px solid var(--danger);
            padding: 1rem;
            border-radius: var(--border-radius-sm);
            margin-bottom: 1.5rem;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }
    </style>
</head>
<body>
    <div class="bg-decoration bg-decoration-1"></div>
    <div class="bg-decoration bg-decoration-2"></div>

    <div class="appointment-container animate__animated animate__fadeIn">
        <div class="appointment-card">
            <div class="card-header">
                <h2><i class="bi bi-calendar2-event"></i> Edit Appointment</h2>
                <div class="mt-2">
                    <span class="status-badge <?= $appointment['status'] ?>">
                        <i class="bi 
                            <?= $appointment['status'] === 'approved' ? 'bi-check-circle-fill' : 
                               ($appointment['status'] === 'pending' ? 'bi-hourglass-split' : 'bi-x-circle-fill') ?>">
                        </i>
                        <?= ucfirst($appointment['status']) ?>
                    </span>
                </div>
            </div>

            <div class="card-body p-4">
                <?php if (!empty($error)): ?>
                    <div class="error-message mb-4">
                        <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="post" class="needs-validation" novalidate>
                    <div class="mb-4 animated-field">
                        <label for="appointment_date" class="form-label">Appointment Date & Time</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-clock"></i></span>
                            <input type="datetime-local" id="appointment_date" name="appointment_date" class="form-control"
                                value="<?= htmlspecialchars(date('Y-m-d\TH:i', strtotime($appointment['appointment_date']))) ?>" required>
                        </div>
                    </div>

                    <div class="mb-4 animated-field" style="animation-delay: 0.1s">
                        <label for="reason" class="form-label">Reason for Appointment</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-chat-square-text"></i></span>
                            <textarea id="reason" name="reason" class="form-control" rows="4" required><?= htmlspecialchars($appointment['reason']) ?></textarea>
                        </div>
                    </div>

                    <div class="mb-4 animated-field" style="animation-delay: 0.2s">
                        <label for="status" class="form-label">Appointment Status</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-flag"></i></span>
                            <select id="status" name="status" class="form-select" required>
                                <option value="pending" <?= $appointment['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="approved" <?= $appointment['status'] === 'approved' ? 'selected' : '' ?>>Approved</option>
                                <option value="cancelled" <?= $appointment['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-3 mt-4">
                        <a href="view_appointment.php" class="btn btn-cancel">
                            <i class="bi bi-arrow-left me-2"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-save text-white">
                            <i class="bi bi-check-circle me-2"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        (function () {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }

                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
</body>
</html>
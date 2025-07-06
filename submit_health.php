<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $condition = trim($_POST['condition']);
    $notes = trim($_POST['notes']);
    $user_id = $user['id'];

    // Validate inputs
    if (empty($condition)) {
        $error = "❌ Please specify your health condition";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO health_records (user_id, `condition`, notes) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $user_id, $condition, $notes);
            
            if ($stmt->execute()) {
                $success = "✅ Health report submitted successfully!";
                // Clear form on success
                $_POST = array();
            } else {
                $error = "❌ Failed to submit report: " . $conn->error;
            }
        } catch (mysqli_sql_exception $e) {
            $error = "❌ Database error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Health Report | UniHealth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="health-report-page">
    <nav class="navbar navbar-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </nav>

    <div class="container health-report-container">
        <div class="health-report-card card shadow-md">
            <div class="card-body">
                <h2 class="card-title text-center">
                    <i class="bi bi-heart-pulse text-primary"></i> Health Report
                </h2>
                
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Health Condition*</label>
                        <input type="text" name="condition" class="form-control" 
                               value="<?= htmlspecialchars($_POST['condition'] ?? '') ?>" 
                               placeholder="e.g., Fever, Headache, Allergies" required>
                        <small class="text-muted">Be specific about your symptoms</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Additional Details</label>
                        <textarea name="notes" class="form-control" rows="5"
                                  placeholder="Describe your symptoms, duration, severity, and any other relevant information"><?= 
                                  htmlspecialchars($_POST['notes'] ?? '') ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-send"></i> Submit Report
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$id = $_GET['id'];
$error = $success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $condition = $_POST['condition'];
  $notes = $_POST['notes'];

  $stmt = $conn->prepare("UPDATE health_records SET `condition`=?, notes=? WHERE id=?");
  $stmt->bind_param("ssi", $condition, $notes, $id);
  
  if ($stmt->execute()) {
    $success = "Health record updated successfully!";
  } else {
    $error = "Error updating record: " . $conn->error;
  }
}

// Get existing data
$stmt = $conn->prepare("SELECT h.*, u.full_name FROM health_records h JOIN users u ON h.user_id = u.id WHERE h.id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$record = $result->fetch_assoc();

if (!$record) {
  header("Location: view_health.php?error=Record not found");
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Health Record | UniHealth</title>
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
      background-color: #f9fafb;
      color: var(--dark);
      min-height: 100vh;
    }

    .health-edit-container {
      max-width: 700px;
      margin: 2rem auto;
      position: relative;
      z-index: 1;
    }

    /* Floating background elements */
    .bg-decoration {
      position: fixed;
      width: 600px;
      height: 600px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(67,97,238,0.05) 0%, rgba(67,97,238,0) 70%);
      z-index: -1;
      animation: float 15s infinite ease-in-out;
    }

    .bg-decoration-1 {
      top: -200px;
      right: -200px;
    }

    .bg-decoration-2 {
      bottom: -200px;
      left: -200px;
      animation-delay: 5s;
      animation-direction: reverse;
    }

    @keyframes float {
      0% { transform: translate(0, 0) rotate(0deg); }
      50% { transform: translate(20px, 20px) rotate(5deg); }
      100% { transform: translate(0, 0) rotate(0deg); }
    }

    /* Health record card */
    .health-record-card {
      background: white;
      border-radius: var(--border-radius);
      box-shadow: var(--shadow-lg);
      overflow: hidden;
      transition: var(--transition);
      position: relative;
    }

    .health-record-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 8px;
      background: linear-gradient(90deg, var(--primary), var(--secondary));
    }

    .card-header {
      padding: 1.5rem;
      border-bottom: 1px solid rgba(0,0,0,0.05);
    }

    .card-header h2 {
      font-family: 'Playfair Display', serif;
      font-weight: 600;
      color: var(--primary-dark);
      margin: 0;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .patient-info {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-top: 1rem;
      padding: 0.75rem;
      background: rgba(67, 97, 238, 0.05);
      border-radius: var(--border-radius-sm);
    }

    .patient-info i {
      font-size: 1.5rem;
      color: var(--primary);
    }

    /* Form styling */
    .health-form {
      padding: 1.5rem;
    }

    .form-label {
      font-weight: 500;
      color: var(--primary-dark);
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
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
      min-height: 150px;
    }

    /* Buttons */
    .form-actions {
      display: flex;
      justify-content: flex-end;
      gap: 1rem;
      margin-top: 1.5rem;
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

    /* Alert styling */
    .alert-message {
      border-radius: var(--border-radius-sm);
      border-left: 4px solid;
      padding: 1rem;
      margin-bottom: 1.5rem;
    }

    .alert-success {
      background: rgba(76, 201, 240, 0.1);
      border-left-color: var(--success);
      color: var(--success);
    }

    .alert-error {
      background: rgba(247, 37, 133, 0.1);
      border-left-color: var(--danger);
      color: var(--danger);
    }

    /* Animation classes */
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

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .health-edit-container {
        padding: 1rem;
      }
      
      .form-actions {
        flex-direction: column;
      }
      
      .btn-save, .btn-cancel {
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="bg-decoration bg-decoration-1"></div>
  <div class="bg-decoration bg-decoration-2"></div>

  <div class="health-edit-container animate__animated animate__fadeIn">
    <div class="health-record-card">
      <div class="card-header">
        <h2><i class="bi bi-clipboard2-pulse"></i> Edit Health Record</h2>
        <div class="patient-info">
          <i class="bi bi-person-circle"></i>
          <div>
            <strong>Patient:</strong> <?= htmlspecialchars($record['full_name']) ?>
            <div class="text-muted small mt-1">
              <i class="bi bi-calendar3"></i> Last updated: <?= date('M j, Y', strtotime($record['recorded_at'])) ?>
            </div>
          </div>
        </div>
      </div>

      <div class="health-form">
        <?php if ($success): ?>
          <div class="alert-message alert-success animate__animated animate__fadeIn">
            <i class="bi bi-check-circle-fill me-2"></i> <?= $success ?>
          </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
          <div class="alert-message alert-error animate__animated animate__fadeIn">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $error ?>
          </div>
        <?php endif; ?>

        <form method="POST" class="needs-validation" novalidate>
          <div class="mb-4 animated-field">
            <label for="condition" class="form-label">
              <i class="bi bi-clipboard2-pulse"></i> Medical Condition
            </label>
            <input type="text" id="condition" name="condition" 
                   class="form-control" 
                   value="<?= htmlspecialchars($record['condition']) ?>" 
                   required>
          </div>

          <div class="mb-4 animated-field" style="animation-delay: 0.1s">
            <label for="notes" class="form-label">
              <i class="bi bi-journal-text"></i> Clinical Notes
            </label>
            <textarea id="notes" name="notes" class="form-control" rows="6" required><?= htmlspecialchars($record['notes']) ?></textarea>
          </div>

          <div class="form-actions">
            <a href="view_health.php" class="btn btn-cancel">
              <i class="bi bi-x-circle me-2"></i> Cancel
            </a>
            <button type="submit" class="btn btn-save text-white">
              <i class="bi bi-save2 me-2"></i> Save Changes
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
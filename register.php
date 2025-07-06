<?php
session_start();
include 'connect.php';

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize input
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validate inputs
    if (empty($full_name) || empty($email) || empty($password)) {
        $error = "❌ All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "❌ Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $error = "❌ Password must be at least 8 characters.";
    } else {
        // Check if user already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "❌ Email already registered.";
        } else {
            // Hash password and create account
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $full_name, $email, $hashed);

            if ($stmt->execute()) {
                $success = "✅ Registration successful! You can now login.";
                // Clear form fields after successful registration
                $full_name = $email = '';
            } else {
                $error = "❌ Registration failed: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | UniHealth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #d1f3ff, #f0f9ff);
            display: flex;
            align-items: center;
            min-height: 100vh;
        }
        .register-card {
            max-width: 450px;
            margin: auto;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }
        .form-control {
            border-radius: 8px;
            padding: 12px;
        }
        .btn-register {
            border-radius: 30px;
            padding: 10px;
            font-weight: 600;
            background: linear-gradient(to right, #0d6efd, #0b5ed7);
            border: none;
        }
        .password-strength {
            height: 4px;
            margin-top: 5px;
            background: #e9ecef;
            border-radius: 2px;
            overflow: hidden;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="card p-4 shadow register-card">
            <div class="text-center mb-4">
                <h3 class="text-primary"><i class="bi bi-heart-pulse"></i> UniHealth Registration</h3>
                <p class="text-muted">Create your account to get started</p>
            </div>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= $success ?>
                </div>
            <?php elseif (!empty($error)): ?>
                <div class="alert alert-danger d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="registerForm">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="full_name" value="<?= htmlspecialchars($full_name ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="password" required>
                    <div class="password-strength">
                        <div id="password-strength-bar" class="h-100"></div>
                    </div>
                    <small class="text-muted">Minimum 8 characters</small>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-register mt-3">
                    <i class="bi bi-person-plus"></i> Register
                </button>
                <p class="mt-3 text-center text-muted">
                    Already have an account? <a href="login.php" class="text-primary">Login here</a>
                </p>
            </form>
        </div>
    </div>

    <script>
        // Password strength indicator
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('password-strength-bar');
            let strength = 0;
            
            if (password.length > 0) strength += 20;
            if (password.length >= 8) strength += 30;
            if (/[A-Z]/.test(password)) strength += 15;
            if (/\d/.test(password)) strength += 15;
            if (/[^A-Za-z0-9]/.test(password)) strength += 20;
            
            strengthBar.style.width = Math.min(strength, 100) + '%';
            strengthBar.style.backgroundColor = strength < 40 ? '#dc3545' : 
                                              strength < 70 ? '#ffc107' : '#28a745';
        });
    </script>
</body>
</html>
<?php
session_start();
include 'connect.php';

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($full_name) || empty($email) || empty($password)) {
        $error = "❌ All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "❌ Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $error = "❌ Password must be at least 8 characters.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = "❌ Email already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $full_name, $email, $hashed);

            if ($stmt->execute()) {
                $success = "✅ Registration successful! You can now login.";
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | UniHealth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #e0f2fe, #f0f9ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        .register-container {
            perspective: 1000px;
        }
        .register-card {
            max-width: 450px;
            margin: auto;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(67, 97, 238, 0.2);
            transform-style: preserve-3d;
            transition: all 0.5s ease;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .register-card:hover {
            transform: translateY(-5px) rotateX(5deg);
            box-shadow: 0 20px 40px rgba(67, 97, 238, 0.3);
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid rgba(67, 97, 238, 0.2);
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.15);
        }
        .btn-register {
            border-radius: 50px;
            padding: 12px;
            font-weight: 600;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            border: none;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.3);
        }
        .password-strength {
            height: 6px;
            margin-top: 8px;
            background: #e9ecef;
            border-radius: 3px;
            overflow: hidden;
        }
        .password-strength-bar {
            height: 100%;
            width: 0;
            transition: width 0.3s ease, background-color 0.3s ease;
        }
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: -1;
            overflow: hidden;
        }
        .shape {
            position: absolute;
            opacity: 0.1;
            border-radius: 50%;
            background: linear-gradient(135deg, #4361ee, #7209b7);
            animation: float 15s infinite linear;
        }
        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
            100% { transform: translateY(0) rotate(360deg); }
        }
        .brand-logo {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="floating-shapes">
        <div class="shape" style="width: 300px; height: 300px; top: -50px; left: -50px; animation-delay: 0s;"></div>
        <div class="shape" style="width: 200px; height: 200px; bottom: -30px; right: -30px; animation-delay: 5s;"></div>
    </div>

    <div class="container py-5 register-container">
        <div class="card p-4 p-md-5 register-card animate__animated animate__fadeIn">
            <div class="text-center mb-4">
                <div class="brand-logo">
                    <i class="bi bi-heart-pulse"></i> UniHealth
                </div>
                <h3 class="text-dark">Create Your Account</h3>
                <p class="text-muted">Join our health community today</p>
            </div>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success d-flex align-items-center animate__animated animate__fadeIn">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= $success ?>
                </div>
            <?php elseif (!empty($error)): ?>
                <div class="alert alert-danger d-flex align-items-center animate__animated animate__shakeX">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="registerForm">
                <div class="mb-4">
                    <label class="form-label">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" name="full_name" value="<?= htmlspecialchars($full_name ?? '') ?>" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" name="password" id="password" required>
                    </div>
                    <div class="password-strength mt-2">
                        <div id="password-strength-bar" class="password-strength-bar"></div>
                    </div>
                    <small class="text-muted">Minimum 8 characters with uppercase, number & symbol</small>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-register mt-3">
                    <i class="bi bi-person-plus me-2"></i> Create Account
                </button>
                <p class="mt-4 text-center text-muted">
                    Already have an account? <a href="login.php" class="text-primary fw-bold">Sign In</a>
                </p>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('password-strength-bar');
            let strength = 0;
            
            if (password.length > 0) strength += 20;
            if (password.length >= 8) strength += 30;
            if (/[A-Z]/.test(password)) strength += 20;
            if (/\d/.test(password)) strength += 15;
            if (/[^A-Za-z0-9]/.test(password)) strength += 15;
            
            strengthBar.style.width = Math.min(strength, 100) + '%';
            strengthBar.style.backgroundColor = strength < 40 ? '#dc3545' : 
                                              strength < 70 ? '#ffc107' : '#28a745';
        });
    </script>
</body>
</html>
<?php
session_start();
include 'connect.php';

$error = '';
$success = '';

// Check if token is valid
if (isset($_GET['token'])) {
    $token = $_GET['token'];
    
    $stmt = $conn->prepare("SELECT id, email FROM users WHERE reset_token = ? AND reset_expires > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows !== 1) {
        $error = "❌ Invalid or expired reset link. Please request a new one.";
    }
} else {
    header("Location: forgot_password.php");
    exit();
}

// Process password reset
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($password) || empty($confirm_password)) {
        $error = "❌ Please enter and confirm your new password";
    } elseif ($password !== $confirm_password) {
        $error = "❌ Passwords do not match";
    } elseif (strlen($password) < 8) {
        $error = "❌ Password must be at least 8 characters";
    } else {
        // Hash new password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Update password and clear reset token
        $stmt = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE reset_token = ?");
        $stmt->bind_param("ss", $hashed_password, $token);
        
        if ($stmt->execute()) {
            $success = "✅ Password updated successfully! You can now <a href='login.php'>login</a> with your new password.";
        } else {
            $error = "❌ An error occurred. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password | UniHealth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            display: flex;
            align-items: center;
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
        }
        
        .reset-card {
            max-width: 500px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            border: none;
            background: rgba(255, 255, 255, 0.95);
        }
        
        .reset-header {
            background: linear-gradient(135deg, #1976d2, #0d47a1);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .reset-body {
            padding: 2.5rem;
        }
        
        .form-control {
            border-radius: 12px;
            padding: 14px;
            border: 2px solid #e9ecef;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #1976d2;
            box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.2);
        }
        
        .btn-reset {
            border-radius: 50px;
            padding: 12px;
            font-weight: 600;
            background: linear-gradient(135deg, #1976d2, #0d47a1);
            border: none;
            transition: all 0.3s;
            width: 100%;
        }
        
        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(25, 118, 210, 0.3);
        }
        
        .password-container {
            position: relative;
        }
        
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }
        
        .password-strength {
            height: 5px;
            background: #e9ecef;
            border-radius: 5px;
            margin-top: 5px;
            overflow: hidden;
        }
        
        .strength-meter {
            height: 100%;
            width: 0;
            transition: width 0.3s;
        }
        
        .health-icon {
            position: absolute;
            opacity: 0.1;
            z-index: -1;
            font-size: 10rem;
            color: #1976d2;
        }
        
        .icon-key {
            bottom: 20px;
            right: 30px;
            animation: float 6s infinite ease-in-out;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body>
    <i class="bi bi-key health-icon icon-key"></i>
    
    <div class="container">
        <div class="card reset-card mx-auto animate__animated animate__fadeIn">
            <div class="reset-header">
                <h3><i class="bi bi-key-fill"></i> Create New Password</h3>
                <p class="mb-0">Choose a strong, secure password</p>
            </div>
            <div class="card-body reset-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center animate__animated animate__shakeX">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?= $error ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success d-flex align-items-center animate__animated animate__fadeIn">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <?= $success ?>
                    </div>
                <?php else: ?>
                    <form method="POST" id="resetForm">
                        <div class="mb-4 password-container">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="password" name="password" required
                                   placeholder="Enter new password (min 8 characters)">
                            <i class="bi bi-eye-fill toggle-password" id="togglePassword"></i>
                            <div class="password-strength">
                                <div class="strength-meter" id="strengthMeter"></div>
                            </div>
                        </div>
                        <div class="mb-4 password-container">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required
                                   placeholder="Confirm your new password">
                            <i class="bi bi-eye-fill toggle-password" id="toggleConfirmPassword"></i>
                        </div>
                        <button type="submit" class="btn btn-primary btn-reset mt-3">
                            <i class="bi bi-arrow-repeat me-2"></i> Reset Password
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Form submission enhancement
        document.getElementById('resetForm').addEventListener('submit', function() {
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Updating...';
        });
        
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPassword = document.getElementById('confirm_password');
        
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('bi-eye-fill');
            this.classList.toggle('bi-eye-slash-fill');
        });
        
        toggleConfirmPassword.addEventListener('click', function() {
            const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPassword.setAttribute('type', type);
            this.classList.toggle('bi-eye-fill');
            this.classList.toggle('bi-eye-slash-fill');
        });
        
        // Password strength meter
        password.addEventListener('input', function() {
            const strengthMeter = document.getElementById('strengthMeter');
            const strength = calculatePasswordStrength(this.value);
            
            strengthMeter.style.width = `${strength.score * 25}%`;
            
            if (strength.score < 2) {
                strengthMeter.style.backgroundColor = '#dc3545';
            } else if (strength.score < 4) {
                strengthMeter.style.backgroundColor = '#fd7e14';
            } else {
                strengthMeter.style.backgroundColor = '#28a745';
            }
        });
        
        function calculatePasswordStrength(password) {
            let score = 0;
            
            // Length
            if (password.length > 7) score++;
            if (password.length > 11) score++;
            
            // Contains numbers
            if (/\d/.test(password)) score++;
            
            // Contains special chars
            if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) score++;
            
            // Contains both lower and upper case
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) score++;
            
            return { score: Math.min(score, 4) };
        }
    </script>
</body>
</html>
<?php
session_start();
include 'connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {
        $error = "❌ Please enter your email address";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id, full_name FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Generate reset token (valid for 1 hour)
            $token = bin2hex(random_bytes(32));
            $expires = date("Y-m-d H:i:s", time() + 3600);
            
            // Store token in database
            $stmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?");
            $stmt->bind_param("ssi", $token, $expires, $user['id']);
            $stmt->execute();
            
            // Send reset email (in a real app, you would actually send an email)
            $reset_link = "https://yourdomain.com/reset_password.php?token=$token";
            
            // For demo purposes, we'll just show the link
            $success = "📧 Password reset link sent to your email (demo: <a href='$reset_link'>$reset_link</a>)";
            
            // In production, you would actually send an email:
            /*
            $to = $email;
            $subject = "UniHealth Password Reset";
            $message = "Hello {$user['full_name']},\n\n";
            $message .= "You requested a password reset. Click the link below to reset your password:\n";
            $message .= "$reset_link\n\n";
            $message .= "This link will expire in 1 hour.\n\n";
            $message .= "If you didn't request this, please ignore this email.\n";
            $headers = "From: no-reply@yourdomain.com";
            mail($to, $subject, $message, $headers);
            */
        } else {
            $error = "❌ No account found with that email address";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password | UniHealth</title>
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
        
        .back-to-login {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .health-icon {
            position: absolute;
            opacity: 0.1;
            z-index: -1;
            font-size: 10rem;
            color: #1976d2;
        }
        
        .icon-lock {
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
    <i class="bi bi-shield-lock health-icon icon-lock"></i>
    
    <div class="container">
        <div class="card reset-card mx-auto animate__animated animate__fadeIn">
            <div class="reset-header">
                <h3><i class="bi bi-shield-lock"></i> Reset Password</h3>
                <p class="mb-0">Enter your email to receive a reset link</p>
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
                <?php endif; ?>
                
                <form method="POST" id="resetForm">
                    <div class="mb-4">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= htmlspecialchars($email ?? '') ?>" required
                               placeholder="Enter your registered email">
                    </div>
                    <button type="submit" class="btn btn-primary btn-reset mt-3">
                        <i class="bi bi-envelope-fill me-2"></i> Send Reset Link
                    </button>
                </form>
                
                <div class="back-to-login">
                    <a href="login.php" class="text-primary"><i class="bi bi-arrow-left"></i> Back to Login</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form submission enhancement
        document.getElementById('resetForm').addEventListener('submit', function() {
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Sending...';
        });
    </script>
</body>
</html>
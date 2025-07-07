<?php
session_start();
include 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate inputs
    if (empty($email) || empty($password)) {
        $error = "❌ Please enter both email and password";
    } else {
        // Check user credentials
        $stmt = $conn->prepare("SELECT id, full_name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'full_name' => $user['full_name'],
                    'email' => $user['email']
                ];
                
                // Redirect to dashboard
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "❌ Invalid email or password";
            }
        } else {
            $error = "❌ Invalid email or password";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | UniHealth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #1976d2, #0d47a1);
            --secondary-gradient: linear-gradient(135deg, #4cc9f0, #3a86ff);
            --pulse-animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        
        body {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            display: flex;
            align-items: center;
            min-height: 100vh;
            overflow: hidden;
            font-family: 'Poppins', sans-serif;
        }
        
        .particle {
            position: absolute;
            border-radius: 50%;
            background: rgba(25, 118, 210, 0.1);
            z-index: -1;
        }
        
        .login-container {
            position: relative;
            z-index: 10;
        }
        
        .login-card {
            max-width: 450px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
            border: none;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9);
            transform-style: preserve-3d;
            perspective: 1000px;
            transition: all 0.5s ease;
        }
        
        .login-card:hover {
            transform: translateY(-5px) rotateX(1deg);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }
        
        .login-header {
            background: var(--primary-gradient);
            color: white;
            padding: 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(30deg);
            animation: float 6s infinite linear;
        }
        
        .login-header h3 {
            position: relative;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .login-header i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            display: inline-block;
            animation: var(--pulse-animation);
        }
        
        .login-body {
            padding: 2.5rem;
        }
        
        .form-control {
            border-radius: 12px;
            padding: 14px;
            border: 2px solid #e9ecef;
            transition: all 0.3s;
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            border-color: #1976d2;
            box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.2);
        }
        
        .btn-login {
            border-radius: 50px;
            padding: 12px;
            font-weight: 600;
            background: var(--primary-gradient);
            border: none;
            transition: all 0.4s;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }
        
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(25, 118, 210, 0.3);
        }
        
        .btn-login::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to bottom right,
                rgba(255, 255, 255, 0) 45%,
                rgba(255, 255, 255, 0.8) 50%,
                rgba(255, 255, 255, 0) 55%
            );
            transform: rotate(30deg);
            transition: all 0.7s;
        }
        
        .btn-login:hover::after {
            left: 100%;
        }
        
        .forgot-password {
            color: #1976d2;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s;
            position: relative;
        }
        
        .forgot-password:hover {
            color: #0d47a1;
            text-decoration: none;
        }
        
        .forgot-password::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: #0d47a1;
            transition: width 0.3s;
        }
        
        .forgot-password:hover::after {
            width: 100%;
        }
        
        .health-icon {
            position: absolute;
            opacity: 0.1;
            z-index: -1;
            font-size: 10rem;
        }
        
        .icon-heart {
            top: 50px;
            right: 50px;
            color: #f72585;
            animation: float 8s infinite ease-in-out;
        }
        
        .icon-pill {
            bottom: 30px;
            left: 40px;
            color: #4361ee;
            animation: float 6s infinite ease-in-out reverse;
        }
        
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }
        
        .password-container {
            position: relative;
        }
        
        .register-link {
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .register-link:hover {
            text-shadow: 0 0 5px rgba(25, 118, 210, 0.3);
        }
        
        @media (max-width: 576px) {
            .login-card {
                border-radius: 0;
                max-width: 100%;
                min-height: 100vh;
            }
            
            .login-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Background particles -->
    <div class="particle" style="width: 300px; height: 300px; top: -100px; left: -100px;"></div>
    <div class="particle" style="width: 200px; height: 200px; bottom: -50px; right: -50px;"></div>
    
    <!-- Health icons floating in background -->
    <i class="bi bi-heart-pulse health-icon icon-heart"></i>
    <i class="bi bi-capsule health-icon icon-pill"></i>
    
    <div class="container login-container">
        <div class="card login-card mx-auto animate__animated animate__fadeIn">
            <div class="login-header">
                <h3><i class="bi bi-heart-pulse"></i> UniHealth Login</h3>
                <p class="mb-0">Your health journey starts here</p>
            </div>
            <div class="card-body login-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center animate__animated animate__shakeX">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST" id="loginForm">
                    <div class="mb-4">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?= htmlspecialchars($email ?? '') ?>" required
                               placeholder="Enter your email">
                    </div>
                    <div class="mb-4 password-container">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required
                               placeholder="Enter your password">
                        <i class="bi bi-eye-fill toggle-password" id="togglePassword"></i>
                        <div class="text-end mt-2">
                            <a href="forgot_password.php" class="forgot-password">Forgot password?</a>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-login mt-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Login
                    </button>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted">New to UniHealth? 
                        <a href="register.php" class="register-link text-primary">Create account</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form submission enhancement
        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Authenticating...';
        });
        
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('bi-eye-fill');
            this.classList.toggle('bi-eye-slash-fill');
        });
        
        // Create dynamic particles
        function createParticles() {
            const colors = ['rgba(25, 118, 210, 0.1)', 'rgba(76, 201, 240, 0.1)', 'rgba(67, 97, 238, 0.1)'];
            
            for (let i = 0; i < 10; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                const size = Math.random() * 100 + 50;
                const posX = Math.random() * window.innerWidth;
                const posY = Math.random() * window.innerHeight;
                const color = colors[Math.floor(Math.random() * colors.length)];
                const animationDuration = Math.random() * 15 + 10;
                const delay = Math.random() * 5;
                
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.left = `${posX}px`;
                particle.style.top = `${posY}px`;
                particle.style.background = color;
                particle.style.animation = `float ${animationDuration}s ease-in-out ${delay}s infinite`;
                
                document.body.appendChild(particle);
            }
        }
        
        // Initialize particles when page loads
        window.addEventListener('load', createParticles);
    </script>
</body>
</html>
<?php
session_start();
include '../connect.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $sql = "SELECT * FROM admins WHERE username=?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("s", $username);
  $stmt->execute();
  $res = $stmt->get_result();

  if ($res->num_rows === 1) {
    $admin = $res->fetch_assoc();

    if (password_verify($password, $admin['password'])) {
      $_SESSION['admin'] = $admin;
      header("Location: dashboard.php");
      exit;
    } else {
      $error = "❌ Incorrect password.";
    }
  } else {
    $error = "❌ Admin account not found.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login | UniHealth</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../style.css">
  <style>
    body {
      background: linear-gradient(135deg, #f0f4ff, #dbeafe);
      display: flex;
      align-items: center;
      min-height: 100vh;
    }
    .admin-card {
      max-width: 400px;
      margin: auto;
      border-radius: 20px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="card p-4 shadow admin-card">
      <h3 class="text-center text-primary mb-4">Admin Login</h3>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control rounded-input" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control rounded-input" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 rounded-btn">Login</button>
        <p class="mt-3 text-center text-muted small">For UniHealth Admins Only</p>
      </form>
    </div>
  </div>
</body>
</html>

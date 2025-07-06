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
  $stmt->execute();

  $success = "✅ Health record updated.";
}

// Get existing data
$stmt = $conn->prepare("SELECT * FROM health_records WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$record = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Edit Health Record</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5" style="max-width: 600px;">
  <h3 class="text-primary mb-3">📝 Edit Health Record</h3>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Condition</label>
      <input type="text" name="condition" value="<?= htmlspecialchars($record['condition']) ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Notes</label>
      <textarea name="notes" class="form-control" rows="4"><?= htmlspecialchars($record['notes']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="view_health.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
</body>
</html>

  <?php
  session_start();
  include '../connect.php';

  if (!isset($_SESSION['admin'])) {
      header("Location: login.php");
      exit;
  }

  if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
      header("Location: view_health.php?error=invalid_id");
      exit;
  }

  $id = $_GET['id'];

  $stmt = $conn->prepare("DELETE FROM health_records WHERE id = ?");
  $stmt->bind_param("i", $id);

  if ($stmt->execute()) {
      header("Location: view_health.php?success=deleted");
  } else {
      header("Location: view_health.php?error=delete_failed");
  }
  ?>
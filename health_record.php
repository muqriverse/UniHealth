<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Rekod Kesihatan - UniHealth</title>
</head>
<body>
  <h1>Rekod Kesihatan</h1>
  <p>Modul ini akan membolehkan pelajar menyimpan suhu badan, tekanan darah, BMI dan catatan kesihatan.</p>
  <p><a href="dashboard.php">← Kembali ke Dashboard</a></p>
</body>
</html>

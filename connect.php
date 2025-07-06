<?php
$host = 'localhost';
$dbname = 'unihealth_db';
$username = 'root';
$password = '';
$port = 3308; // Laragon default

$conn = new mysqli($host, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

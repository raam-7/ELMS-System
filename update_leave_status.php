<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: login.php');
    exit;
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "leave_management";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_POST['id']) || !isset($_POST['status'])) {
    echo "Error: Missing ID or status.";
    exit;
}

$id = $_POST['id'];
$status = $_POST['status'];

// Use prepared statements to prevent SQL injection
$stmt = $conn->prepare("UPDATE leaves SET approval_status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $id);

if ($stmt->execute()) {
    header('Location: admin_panel.php');
    exit;
} else {
    echo "Error updating record: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

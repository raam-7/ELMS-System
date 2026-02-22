<?php
session_start();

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

// Escape user inputs for security
$user_message = $conn->real_escape_string($_POST['message']);
$username = $conn->real_escape_string($_POST['username']);
$department = $conn->real_escape_string($_POST['department']);
$reason = $conn->real_escape_string($_POST['reason']);
$start_date = $conn->real_escape_string($_POST['start_date']);
$end_date = $conn->real_escape_string($_POST['end_date']);

// Insert query
$sql = "INSERT INTO messages (username, department, reason, start_date, end_date, message) VALUES ('$username', '$department', '$reason', '$start_date', '$end_date', '$user_message')";

if ($conn->query($sql) === TRUE) {
    echo "Message sent to admin successfully!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();


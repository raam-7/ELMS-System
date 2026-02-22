<?php
session_start();
if (!isset($_SESSION['username'])) {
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

// Escape user inputs for security
$username = $_SESSION['username'];
$department = $conn->real_escape_string($_POST['department']);
$reason = $conn->real_escape_string($_POST['reason']);
$start_date = $conn->real_escape_string($_POST['start_date']);
$end_date = $conn->real_escape_string($_POST['end_date']);

// Validate dates
$current_date = date('Y-m-d');
if (strtotime($start_date) < strtotime($current_date)) {
    echo "Error: Start date cannot be in the past.";
    exit;
}
if (strtotime($end_date) < strtotime($start_date)) {
    echo "Error: End date cannot be before start date.";
    exit;
}

// Calculate total leave days requested
$start_date_obj = new DateTime($start_date);
$end_date_obj = new DateTime($end_date);
$leave_days_requested = $start_date_obj->diff($end_date_obj)->days + 1;

// Check total leaves taken by the user
$sql_total_leaves = "SELECT SUM(DATEDIFF(end_date, start_date) + 1) AS total_leaves FROM leaves WHERE username = '$username'";
$result = $conn->query($sql_total_leaves);
$row = $result->fetch_assoc();
$total_leaves_taken = $row['total_leaves'] ?? 0;

// Validate maximum leave limit per request
$max_days_per_request = 15;
if ($leave_days_requested > $max_days_per_request) {
    echo "<p>Error: You cannot apply for more than $max_days_per_request days in a single leave request.</p>";
    echo "<button onclick=\"document.getElementById('messageForm').style.display='block'\">Message Admin</button>";
    echo "<div id='messageForm' style='display:none;'>
            <form action='message_admin.php' method='post'>
                <textarea name='message' placeholder='Write your message to the admin here...' required></textarea>
                <input type='hidden' name='username' value='$username'>
                <input type='hidden' name='department' value='$department'>
                <input type='hidden' name='reason' value='$reason'>
                <input type='hidden' name='start_date' value='$start_date'>
                <input type='hidden' name='end_date' value='$end_date'>
                <button type='submit'>Send Message</button>
            </form>
          </div>";
    echo "<style>
            button {
                padding: 10px 20px;
                background-color: #4CAF50;
                color: white;
                border: none;
                border-radius: 5px;
                cursor: pointer;
            }
            button:hover {
                background-color: #45a049;
            }
            #messageForm {
                margin-top: 10px;
            }
            textarea {
                width: 100%;
                height: 100px;
                padding: 10px;
                margin: 10px 0;
                box-sizing: border-box;
                border: 2px solid #ccc;
                border-radius: 4px;
                background-color: #f8f8f8;
                font-size: 16px;
                resize: none;
            }
        </style>";
    exit;
}

// Validate reason (maximum one line)
if (substr_count($reason, "\n") > 0) {
    echo "Error: Reason cannot contain more than one line.";
    exit;
}

// Validate reason (at least one character)
if (strlen(trim($reason)) == 0) {
    echo "Error: Reason cannot be empty.";
    exit;
}

// Insert query
$sql = "INSERT INTO leaves (username, department, reason, start_date, end_date, status) VALUES ('$username', '$department', '$reason', '$start_date', '$end_date', 'Pending')";

if ($conn->query($sql) === TRUE) {
    $conn->close();
    header('Location: emp.php'); // Redirect to emp.php after successful submission
    exit;
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();


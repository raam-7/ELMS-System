<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: admin_login.php');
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

// Select leave requests query
$sql_leaves = "SELECT * FROM leaves";
$result_leaves = $conn->query($sql_leaves);

// Select messages query
$sql_messages = "SELECT * FROM messages";
$result_messages = $conn->query($sql_messages);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Manage Leaves and Messages</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Admin Panel - Manage Leaves</h1>

    <?php
    if ($result_leaves->num_rows > 0) {
        echo "<table><tr><th>ID</th><th>Username</th><th>Department</th><th>Reason</th><th>Start Date</th><th>End Date</th><th>Approval Status</th><th>Actions</th></tr>";
        while($row = $result_leaves->fetch_assoc()) {
            echo "<tr><td>".$row["id"]."</td><td>".$row["username"]."</td><td>".$row["department"]."</td><td>".$row["reason"]."</td><td>".$row["start_date"]."</td><td>".$row["end_date"]."</td><td>".$row["approval_status"]."</td>";
            echo "<td>";
            if ($row["approval_status"] == "Pending") {
                echo "<form action='update_leave_status.php' method='post' style='display:inline;'>
                        <input type='hidden' name='id' value='".$row['id']."'>
                        <input type='hidden' name='status' value='Approved'>
                        <button type='submit'>Approve</button>
                      </form>
                      <form action='update_leave_status.php' method='post' style='display:inline;'>
                        <input type='hidden' name='id' value='".$row['id']."'>
                        <input type='hidden' name='status' value='Rejected'>
                        <button type='submit'>Reject</button>
                      </form>";
            } else {
                echo $row["approval_status"];
            }
            echo "<form action='delete_leave.php' method='post' style='display:inline;'>
                    <input type='hidden' name='id' value='".$row['id']."'>
                    <button type='submit'>Delete</button>
                  </form>";
            echo "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "No leave requests found.";
    }
    ?>

    <h1>Admin Panel - Messages from Users</h1>

    <?php
    if ($result_messages->num_rows > 0) {
        echo "<table><tr><th>ID</th><th>Username</th><th>Department</th><th>Reason</th><th>Start Date</th><th>End Date</th><th>Message</th></tr>";
        while($row = $result_messages->fetch_assoc()) {
            echo "<tr><td>".$row["id"]."</td><td>".$row["username"]."</td><td>".$row["department"]."</td><td>".$row["reason"]."</td><td>".$row["start_date"]."</td><td>".$row["end_date"]."</td><td>".$row["message"]."</td></tr>";
        }
        echo "</table>";
    } else {
        echo "No messages found.";
    }

    $conn->close();
    ?>

    <br>
    <!-- Button to logout -->
    <button onclick="window.location.href='logout.php';">Logout</button>
</body>
</html>

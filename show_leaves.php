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

// Check if the user is an admin
$isAdmin = isset($_SESSION['admin']) && $_SESSION['admin'] === true;
$username = $_SESSION['username'];

// Select query based on user role
if ($isAdmin) {
    $sql = "SELECT * FROM leaves";
} else {
    $sql = "SELECT * FROM leaves WHERE username = '$username'";
}
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Management - Show Leaves</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Leave Management - Show Leaves</h1>

    <?php
    if ($result->num_rows > 0) {
        echo "<table><tr><th>ID</th><th>Username</th><th>Department</th><th>Reason</th><th>Start Date</th><th>End Date</th><th>Approval Status</th><th>Created At</th>";
        if ($isAdmin) {
            echo "<th>Actions</th>";
        }
        echo "</tr>";
        
        while($row = $result->fetch_assoc()) {
            echo "<tr><td>".$row["id"]."</td><td>".$row["username"]."</td><td>".$row["department"]."</td><td>".$row["reason"]."</td><td>".$row["start_date"]."</td><td>".$row["end_date"]."</td><td>".$row["approval_status"]."</td><td>".$row["created_at"]."</td>";
            if ($isAdmin) {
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
                echo "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "No leave requests found.";
    }

    $conn->close();
    ?>

    <br>
    <!-- Button to redirect to the main page -->
    <button onclick="window.location.href='emp.php';">Back to Main Page</button>

    <?php if ($isAdmin): ?>
    <!-- Button to logout -->
    <button onclick="window.location.href='logout.php';">Logout</button>
    <?php endif; ?>
</body>
</html>

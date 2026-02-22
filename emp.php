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

$username = $_SESSION['username'];

$sql_leaves = "SELECT * FROM leaves WHERE username = '$username'";
$result_leaves = $conn->query($sql_leaves);

$sql_approved_leaves = "SELECT COUNT(*) as total FROM leaves WHERE username = '$username' AND approval_status = 'Approved'";

$result_approved_leaves = $conn->query($sql_approved_leaves);
$row_approved_leaves = $result_approved_leaves->fetch_assoc();
$approvedLeaves = $row_approved_leaves['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: auto;
            overflow: hidden;
        }
        #leaves {
            margin-top: 30px;
            border-collapse: collapse;
            width: 100%;
        }
        #leaves th, #leaves td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        #leaves th {
            background-color: #f2f2f2;
            text-align: left;
        }
        h2 {
            color: #333;
        }
        .styled-select, .styled-textarea {
            width: 100%;
            padding: 10px;
            margin: 5px 0 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .styled-select {
            height: 40px;
        }
        .logout-button {
            background-color: #ff0000;
            color: white;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-left: 20px;
        }
        .logout-button:hover {
            background-color: #cc0000;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-right {
            display: flex;
            align-items: center;
        }
        .contact-link {
            text-decoration: none;
            color: black;
            font-size: 20px;
            margin-right: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Welcome, <?php echo $username; ?></h2>
            <div class="header-right">
                <div class="profile-logo">
    <span style="margin-right: 10px;">Approved Leaves: <?php echo $approvedLeaves; ?></span>
</div>
                <a href="contact.html" class="contact-link">Contact</a>
                <button class="logout-button" onclick="window.location.href='logout2.php'">Logout</button>
            </div>
        </div>

        <h3>Your Leave Requests</h3>
        <table id="leaves">
            <tr>
                <th>Department</th>
                <th>Reason</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Status</th>
                <th>approval_status</th>
            </tr>
            <?php
            if ($result_leaves->num_rows > 0) {
                while ($row = $result_leaves->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['department'] . "</td>";
                    echo "<td>" . $row['reason'] . "</td>";
                    echo "<td>" . $row['start_date'] . "</td>";
                    echo "<td>" . $row['end_date'] . "</td>";
                    echo "<td>" . $row['status'] . "</td>";
                    echo "<td>" . $row['approval_status'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No leave requests found</td></tr>";
            }
            ?>
        </table>

        <h3>Apply for Leave</h3>
        <form action="create_leave.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo $_SESSION['username']; ?>" readonly>

            <label for="department">Department:</label>
            <select id="department" name="department" class="styled-select" required>
                <option value="HR">HR</option>
                <option value="Finance">Finance</option>
                <option value="IT">IT</option>
                <option value="Marketing">Marketing</option>
                <option value="Sales">Sales</option>
            </select>

            <label for="reason">Reason:</label>
            <textarea id="reason" name="reason" rows="4" cols="50" class="styled-textarea" required></textarea>

            <label for="start_date">Start Date:</label>
            <input type="date" id="start_date" name="start_date" required>

            <label for="end_date">End Date:</label>
            <input type="date" id="end_date" name="end_date" required>

            <br><br>
            <input type="submit" value="Apply">
        </form>
    </div>
</body>
</html>

<?php
$conn->close();
?>

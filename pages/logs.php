<?php
session_start();
// Security: Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
include 'database/connect.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Activity Logs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar sticky-top bg-body-tertiary">
        <ul class="nav nav-tabs">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="user.php">User</a></li>
            <li class="nav-item"><a class="nav-link" href="employee.php">Employee</a></li>
            <li class="nav-item"><a class="nav-link active" href="logs.php">Audit Logs</a></li>
            <li class="nav-item ms-auto"><a class="nav-link text-danger" href="logout.php">Logout (<?php echo $_SESSION['username']; ?>)</a></li>
        </ul>
    </nav>
    <div class="container mt-5">
        <h2>SYSTEM ACTIVITY LOGS</h2>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Log ID</th>
                    <th>Date/Time</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM activity_logs ORDER BY log_id DESC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['log_id'] . "</td>";
                        echo "<td>" . $row['timestamp'] . "</td>";
                        echo "<td>" . $row['username'] . " (ID: " . $row['user_id'] . ")</td>";
                        
                        $badgeClass = 'bg-secondary';
                        if($row['action'] == 'LOGIN') $badgeClass = 'bg-success';
                        if($row['action'] == 'ADD_EMPLOYEE') $badgeClass = 'bg-primary';
                        if($row['action'] == 'ADD_USER') $badgeClass = 'bg-info';

                        echo "<td><span class='badge $badgeClass'>" . $row['action'] . "</span></td>";
                        echo "<td>" . $row['description'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center'>No activity recorded yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
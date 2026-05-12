<?php
if (session_status() === PHP_SESSION_NONE) session_start();

include_once __DIR__ . '/connect.php';
include_once __DIR__ . '/logger.php';   

// HANDLE FORM SUBMISSION
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if(!isset($_SESSION['user_id'])) {
        die("Access Denied.");
    }

    $username = $_POST['username'];
    $password = $_POST['password'];
    $employee_id = $_POST['employee_id'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, password, employee_id) VALUES (?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("ssi", $username, $hashed_password, $employee_id);
        if ($stmt->execute()) {
            // --- LOGGING ---
            if(function_exists('logActivity')) {
                logActivity($conn, $_SESSION['user_id'], $_SESSION['username'], "ADD_USER", "Created user: $username");
            }
            // ----------------
            header("Location: ../pages/user.php?success=1");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

// LIST USERS
$sql = "SELECT users.id, users.username, employee.first_name, employee.last_name 
        FROM users 
        LEFT JOIN employee ON users.employee_id = employee.employee_id";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["username"] . "</td>";

        if ($row['first_name']) {
            echo "<td>" . $row["first_name"] . " " . $row["last_name"] . "</td>";
        } else {
            echo "<td class='text-danger'>Not Linked</td>";
        }

        echo "<td><button class='btn btn-sm btn-secondary' disabled>Managed</button></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4' class='text-center'>No users found</td></tr>";
}
?>
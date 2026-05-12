<?php
session_start();
// Include the connection file (relative to this file in database/)
include 'connect.php';

// Include logger if it exists
if (file_exists('logger.php')) {
    include 'logger.php';
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 1. Prepare statement to find user by username
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    if (!$stmt) {
        die("Database Error: " . $conn->error);
    }
    
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        
        // 2. Verify Password
        if (password_verify($password, $row['password'])) {
            // LOGIN SUCCESS: Set session variables
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];

            // 3. Log the action
            if (function_exists('logActivity')) {
                logActivity($conn, $row['id'], $row['username'], "LOGIN", "User logged in successfully.");
            }

            // 4. Redirect UP one level to the main home page
            header("Location: ../pages/home.php");
            exit();
        } else {
            // Incorrect Password
            header("Location: ../index.php?error=Incorrect password");
            exit();
        }
    } else {
        // User not found
        header("Location: ../index.php?error=User not found");
        exit();
    }
    $stmt->close();
    $conn->close();
} else {
    // If someone tries to access this file directly without POST
    header("Location: ../index.php");
    exit();
}
?>
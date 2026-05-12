<?php
// Function to record activity in the database
function logActivity($conn, $userId, $username, $action, $description) {
    // Check if the table exists first to avoid crashes (Optional but safer)
    $checkTable = $conn->query("SHOW TABLES LIKE 'activity_logs'");
    
    if ($checkTable && $checkTable->num_rows > 0) {
        $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, username, action, description) VALUES (?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("isss", $userId, $username, $action, $description);
            $stmt->execute();
            $stmt->close();
        }
    }
}
?>
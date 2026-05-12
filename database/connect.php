<?php
// Database configuration
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "arino_baseline_db";

// Standard XAMPP port is 3306. 
// If your XAMPP shows 3308, change this back to 3308.
$port = 3306; 

// Create connection
// We use try-catch to handle connection errors gracefully
try {
    $conn = new mysqli($servername, $username, $password, $dbname, $port);
} catch (mysqli_sql_exception $e) {
    die("<h3>Database Connection Failed</h3>
         <p>Could not connect to MySQL on port <b>$port</b>.</p>
         <p><b>Solution:</b> Open XAMPP Control Panel, check the Port number for MySQL, and update the <code>\$port</code> variable in <code>database/connect.php</code> to match.</p>
         <p>Error details: " . $e->getMessage() . "</p>");
}

// Check connection legacy style (optional since try-catch catches it above)
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
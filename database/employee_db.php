<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Use include_once and correct path relative to this file
include_once 'connect.php';
include_once 'logger.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Security: Must be logged in
    if(!isset($_SESSION['user_id'])) {
        die("Access Denied: You must be logged in.");
    }

    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $dob = $_POST['dob'];
    $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    // $address = $_POST['address']; // This input was missing in your HTML form, removing it to prevent errors
    $job_title = $_POST['job_title'];
    $department = $_POST['department'];
    $date_hired = $_POST['date_hired'];

    // Removed 'address' from query since it wasn't in your HTML form
    $stmt = $conn->prepare("INSERT INTO employee (first_name, last_name, birth_date, gender, mobile_number, email, job_title, department, date_hired) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if ($stmt) {
        $stmt->bind_param("sssssssss", $first_name, $last_name, $dob, $gender, $mobile, $email, $job_title, $department, $date_hired);

        if ($stmt->execute()) {
            // --- LOGGING ---
            if(function_exists('logActivity')) {
                logActivity($conn, $_SESSION['user_id'], $_SESSION['username'], "ADD_EMPLOYEE", "Added $first_name $last_name");
            }
            // ----------------
            header("Location: ../pages/employee.php?success=1");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Select Data Query (Used by the table in employee.php)
$sql = "SELECT * FROM employee ORDER BY employee_id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["employee_id"] . "</td>";
        echo "<td>" . $row["first_name"] . " " . $row["last_name"] . "</td>";
        echo "<td>" . $row["birth_date"] . "</td>";
        echo "<td>" . $row["gender"] . "</td>";
        echo "<td>" . $row["email"] . "</td>";
        echo "<td>" . $row["mobile_number"] . "</td>";
        echo "<td>" . $row["job_title"] . "</td>";
        echo "<td>" . $row["department"] . "</td>";
        echo "<td>" . $row["date_hired"] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='9' class='text-center'>No employees found</td></tr>";
}
?>
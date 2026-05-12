<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar sticky-top bg-body-tertiary">
        <ul class="nav nav-tabs">
            <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="user.php">User</a></li>
            <li class="nav-item"><a class="nav-link" href="employee.php">Employee</a></li>
            <li class="nav-item"><a class="nav-link" href="logs.php">Audit Logs</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                <li class="nav-item ms-auto"><a class="nav-link text-danger" href="../database/logout.php">Logout</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="container mt-5">
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> User account created and linked.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <h2>CREATE USER ACCOUNT</h2>

        <form action="../database/user_db.php" method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" name="username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Assign to Employee</label>
                <select class="form-select" name="employee_id" required>
                    <option value="" selected disabled>Select an Employee...</option>
                    <?php
                    // FIXED: Use the centralized connection file
                    include '../database/connect.php';

                    // Query just for the dropdown
                    $emp_sql = "SELECT employee_id, first_name, last_name FROM employee";
                    $emp_result = $conn->query($emp_sql);

                    if ($emp_result && $emp_result->num_rows > 0) {
                        while ($emp = $emp_result->fetch_assoc()) {
                            echo "<option value='" . $emp['employee_id'] . "'>" . $emp['first_name'] . " " . $emp['last_name'] . "</option>";
                        }
                    } else {
                        echo "<option disabled>No employees found</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- FIXED: Added name="save_user" so PHP can detect the click -->
            <button type="submit" name="save_user" class="btn btn-primary">Create User</button>
        </form>

        <hr>

        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Username</th>
                    <th scope="col">Linked Employee Name</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php include '../database/user_db.php'; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
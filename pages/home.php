<?php
session_start();

// FIX: index.php is at root, so go up one level with ../
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Dashboard | System</title>
</head>

<body>
    <nav class="navbar sticky-top bg-body-tertiary">
        <ul class="nav nav-tabs">
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="home.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="user.php">User</a></li>
            <li class="nav-item"><a class="nav-link" href="employee.php">Employee</a></li>
            <li class="nav-item"><a class="nav-link" href="logs.php">Audit Logs</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li class="nav-item ms-auto"><a class="nav-link text-danger" href="../database/logout.php">Logout</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="d-flex justify-content-center align-items-center min-vh-100 bg-light">

        <div class="card text-center shadow" style="width: 35rem;">
            <div class="card-body p-5">
                <h2 class="card-title text-primary mb-3">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
                <p class="card-text text-muted">Select an option below to manage the system.</p>
                <hr>
                <div class="d-grid gap-3">
                    <a href="employee.php" class="btn btn-primary btn-lg p-3">
                        Add / View Employees
                    </a>
                    <a href="user.php" class="btn btn-outline-primary btn-lg p-3">
                        User Account Management
                    </a>
                    <a href="logs.php" class="btn btn-info text-white btn-lg p-3">
                        View Audit Logs
                    </a>
                    <a href="../database/logout.php" class="btn btn-danger btn-lg p-3 mt-3">
                        Logout
                    </a>
                </div>
            </div>
        </div>

    </div>
</body>

</html>
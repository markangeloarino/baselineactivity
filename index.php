<?php 
session_start(); 

// FIX: employee.php is inside pages/, not at root level
if (isset($_SESSION['user_id'])) {
    header("Location: pages/home.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Login System</title>
</head>
<body>
    <nav class="navbar sticky-top bg-body-tertiary">
        <ul class="nav nav-tabs">
            <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        </ul>
    </nav>
    <div class="d-flex justify-content-center align-items-center min-vh-100 bg-light">
        <div class="card" style="width: 18rem;">
            <img src="images/user_Icon.png" class="card-img-top" alt="Login Icon" onerror="this.style.display='none'">
            <div class="card-body">
                <h5 class="card-title text-center">Login</h5>
                
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger p-2" role="alert">
                        <?php echo htmlspecialchars($_GET['error']); ?>
                    </div>
                <?php endif; ?>

                <form action="database/login_action.php" method="POST">
                    <div class="form-group mb-3">
                        <label for="username_input">Username</label>
                        <input type="text" name="username" class="form-control" id="username_input" placeholder="Enter username" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="password_input">Password</label>
                        <input type="password" name="password" class="form-control" id="password_input" placeholder="Password" required>
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
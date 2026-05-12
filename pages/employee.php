<?php session_start(); // FIX: was missing entirely — this is why logout never showed ?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar sticky-top bg-body-tertiary">
        <ul class="nav nav-tabs">
            <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="user.php">User</a></li>
            <li class="nav-item"><a class="nav-link active" aria-current="page" href="employee.php">Employee</a></li>
            <li class="nav-item"><a class="nav-link" href="logs.php">Audit Logs</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <!-- FIX: correct path to logout.php -->
                <li class="nav-item ms-auto"><a class="nav-link text-danger" href="../database/logout.php">Logout</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="container mt-5">
        <h2>ADD EMPLOYEE</h2>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> New employee has been registered.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> <?php echo htmlspecialchars($_GET['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- FIX: correct form action path -->
        <form action="../database/employee_db.php" method="POST">

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First name" required>
                </div>
                <div class="col-md-6">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last name" required>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="dob_input" class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" id="dob_input" name="dob" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label d-block">Gender</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="genderMale" value="Male">
                        <label class="form-check-label" for="genderMale">Male</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="Female">
                        <label class="form-check-label" for="genderFemale">Female</label>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="inputEmail4" class="form-label">Email</label>
                    <input type="email" class="form-control" id="inputEmail4" name="email" placeholder="Email" required>
                </div>
                <div class="col-md-6">
                    <label for="phone_number" class="form-label">Mobile Number</label>
                    <input type="tel" class="form-control" id="phone_number" name="mobile" placeholder="0912 345 6789">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="job_title" class="form-label">Job Title</label>
                    <input type="text" class="form-control" id="job_title" name="job_title" placeholder="Job Title">
                </div>
                <div class="col-md-4">
                    <label for="department_input" class="form-label">Department</label>
                    <select id="department_input" name="department" class="form-select">
                        <option selected disabled>Choose...</option>
                        <option value="Finance and Accounting">Finance and Accounting</option>
                        <option value="Human Resources (HR)">Human Resources (HR)</option>
                        <option value="Marketing">Marketing</option>
                        <option value="Sales">Sales</option>
                        <option value="Operations">Operations</option>
                        <option value="Information Technology (IT)">Information Technology (IT)</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="date_input" class="form-label">Date Hired</label>
                    <input type="date" class="form-control" id="date_input" name="date_hired">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Register Employee</button>
        </form>
        <hr>
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Date of Birth</th>
                    <th scope="col">Gender</th>
                    <th scope="col">Email</th>
                    <th scope="col">Mobile Number</th>
                    <th scope="col">Job Title</th>
                    <th scope="col">Department</th>
                    <th scope="col">Date Hired</th>
                </tr>
            </thead>
            <tbody>
                <!-- FIX: correct path to employee_db.php -->
                <?php include '../database/employee_db.php'; ?>
            </tbody>
        </table>
    </div> 
</body>
</html>
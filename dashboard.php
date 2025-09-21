<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('location: ./login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <?php include "./navbar/navbar.php" ?>

    <div class="d-flex">
        <!-- Sidebar -->
        <div class="bg-white border-end shadow-sm flex-shrink-0 d-flex flex-column p-3" style="width:240px; min-height:100vh;">
            <!-- Logo -->
            <a href="#" class="d-flex align-items-center mb-4 text-decoration-none">
                <span class="fs-4 fw-bold text-primary">📊 Menu</span>
            </a>

            <!-- Navigation -->
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="./dashboard.php" class="nav-link active">Home</a>
                </li>
                <li>
                    <a href="./blogs/index.php" class="nav-link">Blogs</a>
                </li>
                <li>
                    <a href="./profile/profile.php" class="nav-link">Profile</a>
                </li>
            </ul>

            <!-- User info -->
            <div class="border-top pt-3 mt-auto">
                <div class="d-flex align-items-center mb-2">
                    <div class="flex-grow-1">
                        <strong class="small"><?php echo $_SESSION['email']; ?></strong>
                    </div>
                </div>
                <a href="./logout.php" class="btn btn-sm btn-danger w-100">Logout</a>
            </div>
        </div>

        <!-- Main content -->
        <div class="flex-grow-1 d-flex flex-column align-items-center py-5" style="min-height: 85vh;">

            <div class="text-center p-5 bg-white shadow-sm rounded w-75">
                <h1 class="display-4 fw-bold text-primary mb-3">Welcome, <?php echo $_SESSION['name']; ?>!</h1>
                <p class="lead text-muted mb-4">
                    Welcome to your personalized dashboard. Get a quick overview of your data and manage your projects effortlessly.
                </p>

                <div class="mt-4">
                    <a href="#" class="btn btn-primary btn-lg me-2">Explore Dashboard</a>
                    <a href="#" class="btn btn-outline-secondary btn-lg">View Analytics</a>
                </div>

                <!-- Quick Stats Cards -->
                <div class="d-flex gap-3 mt-5 flex-wrap justify-content-center">
                    <div class="card text-center shadow-sm p-3" style="width: 12rem;">
                        <h5>Total Blogs</h5>
                        <p class="fs-3 fw-bold text-primary">12</p>
                    </div>
                    <div class="card text-center shadow-sm p-3" style="width: 12rem;">
                        <h5>Profile Completeness</h5>
                        <p class="fs-3 fw-bold text-success">85%</p>
                    </div>
                    <div class="card text-center shadow-sm p-3" style="width: 12rem;">
                        <h5>Notifications</h5>
                        <p class="fs-3 fw-bold text-warning">3</p>
                    </div>
                </div>

                <!-- Notification Alert -->
                <div class="mt-4 w-100">
                    <div class="alert alert-info d-flex align-items-center" role="alert">
                        <div>
                            Your profile is 85% complete. Complete it to get better recommendations.
                        </div>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="mt-4 w-75">
                    <input type="text" class="form-control" placeholder="Search your blogs or projects...">
                </div>

                <!-- Shortcut Buttons -->
                <div class="mt-4 d-flex gap-2 flex-wrap justify-content-center">
                    <a href="./blogs/add.php" class="btn btn-success">Add New Blog</a>
                    <a href="./profile/profile.php" class="btn btn-primary">Edit Profile</a>
                    <a href="#" class="btn btn-warning text-white">View Reports</a>
                </div>

                <!-- Recent Blogs -->
                <div class="mt-5 w-100">
                    <h4 class="mb-3">Recent Blogs</h4>
                    <ul class="list-group">
                        <li class="list-group-item">How to use PHP sessions effectively</li>
                        <li class="list-group-item">Boosting your Bootstrap UI</li>
                        <li class="list-group-item">Tips for writing clean PHP code</li>
                    </ul>
                </div>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
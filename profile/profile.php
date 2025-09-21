<?php
session_start();
include '../db.php';

if (!isset($_SESSION['email'])) {
    header('location: ../login.php');
    exit;
}

$user_email = $_SESSION['email'];
$sql = "SELECT * FROM user_table WHERE email='$user_email'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">
    <?php include "../navbar/navbar.php" ?>

    <?php include "../sidebar/sidebar.php" ?>

    <!-- Main content -->
    <div class="flex-grow-1 p-4">
        <div class="container mt-3">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white">
                            <h4 class="mb-0">My Profile</h4>
                        </div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; font-size: 3rem;">
                                            <?php echo strtoupper(substr($user['firstname'], 0, 1)); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <h3 class="fw-bold"><?php echo $user['firstname'] . ' ' . $user['lastname']; ?></h3>
                                    <p class="text-muted"><?php echo $user['email']; ?></p>
                                    <a href="./settings.php" class="btn btn-primary">Edit Profile</a>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold">First Name</h6>
                                            <p class="card-text"><?php echo $user['firstname']; ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold">Last Name</h6>
                                            <p class="card-text"><?php echo $user['lastname']; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold">Email Address</h6>
                                            <p class="card-text"><?php echo $user['email']; ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold">Password</h6>
                                            <p class="card-text">••••••••</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
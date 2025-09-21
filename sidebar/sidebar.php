<?php
// Get the name of the current script (e.g., "settings.php", "profile.php")
$currentPage = basename($_SERVER['PHP_SELF']);
// Get the name of the current directory (e.g., "blogs", "profile")
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sidebar</title>
</head>


<body>
    <div class="d-flex">
        <div class="bg-white border-end shadow-sm flex-shrink-0 d-flex flex-column p-3" style="width:240px; min-height:100vh;">
            <a href="../dashboard.php" class="d-flex align-items-center mb-4 text-decoration-none">
                <span class="fs-4 fw-bold text-primary">📊 Menu</span>
            </a>

            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="../dashboard.php" class="nav-link <?php if ($currentPage == 'dashboard.php') echo 'active'; ?>">Home</a>
                </li>
                <li>
                    <a href="../blogs/index.php" class="nav-link <?php if ($currentDir == 'blogs') echo 'active'; ?>">Blogs</a>
                </li>
                <li>
                    <a href="../profile/profile.php" class="nav-link <?php if ($currentDir == 'profile') echo 'active'; ?>">Profile</a>
                </li>
            </ul>

            <div class="border-top pt-3 mt-auto">
                <div class="d-flex align-items-center mb-2">
                    <div class="flex-grow-1">
                        <strong class="small"><?php echo $_SESSION['email']; ?></strong>
                    </div>
                </div>
                <a href="../logout.php" class="btn btn-sm btn-danger w-100">Logout</a>
            </div>

        </div>

</body>

</html>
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

$errorfirst = $errorsecond = $errorthird = $errorfourth = '';
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update_info'])) {
        $firstname = htmlspecialchars($_POST['firstname']);
        $lastname = htmlspecialchars($_POST['lastname']);
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);

        if ($firstname == '') $errorfirst = 'The first name is required';
        if ($lastname == '') $errorsecond = 'The last name is required';
        if ($email == '') $errorthird = 'The email is required';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errorthird = "Enter a valid email";
        if ($password == '') $errorfourth = 'The password is required';

        if (!$errorfirst && !$errorsecond && !$errorthird && !$errorfourth) {
            $sql_update = "UPDATE user_table SET firstname='$firstname', lastname='$lastname', email='$email', password='$password' WHERE email='$user_email'";
            if ($conn->query($sql_update) === TRUE) {
                $_SESSION['email'] = $email;
                $_SESSION['name'] = $firstname;
                $message = 'Information updated successfully';
                $user['firstname'] = $firstname;
                $user['lastname'] = $lastname;
                $user['email'] = $email;
                $user['password'] = $password;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        p {
            color: red;
        }

        .success-message {
            color: green;
        }

        .back a {
            color: white;
            text-decoration: none;
        }
    </style>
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
                            <h4 class="mb-0">Settings</h4>
                        </div>
                        <div class="card-body">
                            <p class="success-message"><?php echo $message; ?></p>
                            <form action="" method="post">
                                <div class="mb-3">
                                    <label for="firstname" class="form-label">First Name</label>
                                    <input type="text" class="form-control" name="firstname" id="firstname" value="<?php echo $user['firstname']; ?>">
                                    <p><?php echo $errorfirst; ?></p>
                                </div>
                                <div class="mb-3">
                                    <label for="lastname" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" name="lastname" id="lastname" value="<?php echo $user['lastname']; ?>">
                                    <p><?php echo $errorsecond; ?></p>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" id="email" value="<?php echo $user['email']; ?>">
                                    <p><?php echo $errorthird; ?></p>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" name="password" id="password" value="<?php echo $user['password']; ?>">
                                    <p><?php echo $errorfourth; ?></p>
                                </div>
                                <button type="submit" name="update_info" class="btn btn-success">Update Info</button>
                                <button type="submit" name="back" class="btn btn-success back"> <a href="./profile.php">Back to profile</a></button>
                            </form>
                            </form>

                            <hr>

                            <h5 class="text-danger">Danger Zone</h5>
                            <p class="text-muted">Once you delete your account, there is no going back.</p>
                            <a href="./delete_account.php" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete your account? This action cannot be undone.')">Delete Account</a>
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
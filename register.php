<?php
session_start();
include './db.php';

$errorfirst = $errorsecond = $errorthird = $errorfourth = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
$sql = "INSERT INTO user_table (firstname,lastname,email,password) VALUES ('$firstname','$lastname','$email','$password')";
if ($conn->query($sql) === TRUE) {
header('location: ./login.php');
exit;
}
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
p{
color:red;
}
</style>
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">
<div class="card shadow p-4 rounded">
<h3 class="text-center mb-4">Register</h3>
<form action="" method="post">
<div class="mb-3">
<label for="firstname" class="form-label">First Name</label>
<input type="text" class="form-control" name="firstname" id="firstname">
<p><?php echo $errorfirst; ?></p>
</div>
<div class="mb-3">
<label for="lastname" class="form-label">Last Name</label>
<input type="text" class="form-control" name="lastname" id="lastname">
<p><?php echo $errorsecond; ?></p>
</div>
<div class="mb-3">
<label for="email" class="form-label">Email</label>
<input type="email" class="form-control" name="email" id="email">
<p><?php echo $errorthird; ?></p>
</div>
<div class="mb-3">
<label for="password" class="form-label">Password</label>
<input type="password" class="form-control" name="password" id="password">
<p><?php echo $errorfourth; ?></p>
</div>
<button type="submit" class="btn btn-primary w-100">Register</button>
<p class="text-center mt-3">Already have an account? <a href="./login.php">Login here</a></p>
</form>
</div>
</div>
</div>
</div>
</body>
</html>
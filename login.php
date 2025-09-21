<?php
session_start();
include './db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
$email = htmlspecialchars($_POST['email']);
$password = htmlspecialchars($_POST['password']);

if ($email == '' || $password == '') {
$error = "Both fields are required";
} else {
$sql = "SELECT * FROM user_table WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
$_SESSION['email'] = $email;
$user = $result->fetch_assoc();
$_SESSION['name'] = $user['firstname'];
header('location: ./dashboard.php');
exit;
} else {
$error = "Invalid credentials";
}
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login</title>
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
<h3 class="text-center mb-4">Login</h3>
<form action="" method="post">
<div class="mb-3">
<label for="email" class="form-label">Email</label>
<input type="email" class="form-control" name="email" id="email">
</div>
<div class="mb-3">
<label for="password" class="form-label">Password</label>
<input type="password" class="form-control" name="password" id="password">
</div>
<p><?php echo $error; ?></p>
<button type="submit" class="btn btn-primary w-100">Login</button>
<p class="text-center mt-3">Don't have an account? <a href="./register.php">Register here</a></p>
</form>
</div>
</div>
</div>
</div>
</body>
</html>
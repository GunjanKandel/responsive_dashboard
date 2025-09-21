<?php
session_start();
include '../db.php';
if (!isset($_SESSION['email'])) {
    header('location: ../login.php');
    exit;
}
$image = '';
$imageerror = $titleerror = $nameerror = $contenterror = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $blogtitle   = htmlspecialchars($_POST['blogtitle']);
    $authorname  = htmlspecialchars($_POST['authorname']);
    $blogcontent = htmlspecialchars($_POST['blogcontent']);
    $image = $_FILES['image'];
    $filename = $image['name'];
    $filepath = 'uploads/' . $filename;

    if ($blogtitle == '') $titleerror = 'Title is required';
    if ($authorname == '')  $nameerror = 'Author name is required';
    if ($blogcontent == '')  $contenterror = 'Description is required';
    if ($filename == '')  $imageerror = 'image is required';

    if (!$titleerror && !$nameerror && !$contenterror && !$imageerror) {
        if (move_uploaded_file($image["tmp_name"], $filepath)) {
            $sql = "INSERT INTO blog_table (blogtitle, authorname, blogcontent,image) VALUES ('$blogtitle','$authorname','$blogcontent','$filepath')";
            $result = $conn->query($sql);
            if ($result === TRUE) {
                header('location: ./index.php');
                exit;
            } else {
                echo "Error: " . $conn->error;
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
    <title>Add Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

</head>
<style>
    P {
        color: red;
    }
</style>

<body class="bg-light">
    <?php include "../navbar/navbar.php" ?>
    <?php include "../sidebar/sidebar.php" ?>

    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="d-flex justify-content-between align-items-center card-header bg-primary text-white">
                <h4 class="mb-0">Add New Blog</h4>
                <a href="./index.php" class="btn btn-outline-light">
                    <i class="bi bi-arrow-left"></i> Back
                </a>

            </div>

            <div class="card-body">

                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Blog Title</label>
                        <input type="text" name="blogtitle" class="form-control" id="title" placeholder="Enter blog title">
                        <p><?php echo $titleerror; ?></p>
                    </div>

                    <div class="mb-3">
                        <label for="author" class="form-label">Author Name</label>
                        <input type="text" name="authorname" class="form-control" id="author" placeholder="Enter author name">
                        <p><?php echo $nameerror; ?></p>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Blog Content</label>
                        <textarea name="blogcontent" class="form-control" id="content" rows="6" placeholder="Write your blog content..."></textarea>
                        <p><?php echo $contenterror; ?></p>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Blog Image</label>
                        <input type="file" name="image" class="form-control" id="image" accept="image/*">
                        <p><?php echo $imageerror; ?></p>
                    </div>

                    <button type="submit" class="btn btn-success">Add Blog</button>
                    <button type="reset" class="btn btn-secondary ms-2">Reset</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
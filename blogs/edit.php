<?php
session_start();
include '../db.php';
if (!isset($_SESSION['email'])) {
    header('location: ../login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('location: ./index.php');
    exit;
}

$edited_id = $_GET['id'];
$blogtitle = $authorname = $blogcontent = '';
$titleerror = $nameerror = $contenterror = '';

$sql_select = "SELECT * FROM blog_table WHERE id='$edited_id'";
$result_select = $conn->query($sql_select);

if ($result_select && $result_select->num_rows > 0) {
    $row = $result_select->fetch_assoc();
    $blogtitle = $row['blogtitle'];
    $authorname = $row['authorname'];
    $blogcontent = $row['blogcontent'];
} else {

    echo "Blog post not found.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $blogtitle   = htmlspecialchars($_POST['blogtitle']);
    $authorname  = htmlspecialchars($_POST['authorname']);
    $blogcontent = htmlspecialchars($_POST['blogcontent']);
    $originalname = pathinfo($_FILES['image']['name'], PATHINFO_FILENAME);
    $filename = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $filepath = 'uploads/' . $originalname . '_' . uniqid() . '.' . $filename;

    if (empty($_FILES['image']['name'])) {
        $filepath = $row['image'];
    }
    if (empty($blogtitle)) {
        $titleerror = 'Title is required';
    }
    if (empty($authorname)) {
        $nameerror = 'Author name is required';
    }
    if (empty($blogcontent)) {
        $contenterror = 'Description is required';
    }

    if (empty($titleerror) && empty($nameerror) && empty($contenterror)) {
        if (!empty($_FILES['image']['name'])) {
            unlink($row['image']);
            move_uploaded_file($_FILES['image']['tmp_name'], $filepath);
        }
        $sql_update = "UPDATE blog_table SET blogtitle='$blogtitle', authorname='$authorname', blogcontent='$blogcontent',image='$filepath' WHERE id='$edited_id'";
        $result_update = $conn->query($sql_update);
        if ($result_update === TRUE) {
            header('location: ./index.php');
            exit;
        } else {
            echo "Error updating record: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .error-message {
            color: red;
            font-size: 0.9em;
        }
    </style>
</head>

<body class="bg-light">
    <?php include "../navbar/navbar.php" ?>
    <?php
    include "../sidebar/sidebar.php";
    ?>

    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Edit Blog</h4>
            </div>
            <div class="card-body">
                <form action="edit.php?id=<?php echo htmlspecialchars($edited_id); ?>" method="post" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label for="title" class="form-label">Blog Title</label>
                        <input type="text" name="blogtitle" class="form-control" id="title"
                            placeholder="Enter blog title" value="<?php echo htmlspecialchars($blogtitle); ?>">
                        <div class="error-message"><?php echo $titleerror; ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="author" class="form-label">Author Name</label>
                        <input type="text" name="authorname" class="form-control" id="author"
                            placeholder="Enter author name" value="<?php echo htmlspecialchars($authorname); ?>">
                        <div class="error-message"><?php echo $nameerror; ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Blog Content</label>
                        <textarea name="blogcontent" class="form-control" id="content" rows="6"
                            placeholder="Write your blog content..."><?php echo htmlspecialchars($blogcontent); ?></textarea>
                        <div class="error-message"><?php echo $contenterror; ?></div>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Blog Image</label>
                        <input type="file" name="image" class="form-control" id="image" accept="image/*">

                    </div>

                    <button type="submit" class="btn btn-success">Update Blog</button>
                    <a href="./index.php" class="btn btn-secondary ms-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
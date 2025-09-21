<?php
session_start();
include '../db.php';
if (!isset($_SESSION['email'])) {
    header('location: ../login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Minimal Dashboard - Blogs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .row-highlight {
            background-color: yellow !important;
            /* highlight entire row yellow */
            font-weight: bold;
        }
    </style>
</head>

<body class="bg-light">
    <?php include "../navbar/navbar.php" ?>
    <?php include "../sidebar/sidebar.php" ?>

    <div class="container-fluid p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-bold">Blogs</h2>
            <a href="./add.php" class="btn btn-primary text-white">Add Blog</a>
        </div>

        <!-- Search form -->
        <div class="mb-3">
            <input type="text" id="searchInput" class="form-control" placeholder="Search by title...">
        </div>

        <!-- Blogs Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped bg-white" id="blogsTable">
                <thead class="table-primary">
                    <tr>
                        <th>S.n</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Author</th>
                        <th>Images</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $sql = "SELECT * FROM blog_table";
                    $result = $conn->query($sql);
                    $i = 1;

                    while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td><?php echo $row['blogtitle']; ?></td>
                            <td><?php echo $row['blogcontent']; ?></td>
                            <td><?php echo $row['authorname']; ?></td>
                            <td><img src="<?php echo $row['image']; ?>" style="height: 40px; width: 40px;"></td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                    <?php
                        $i++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById("searchInput");
        const table = document.getElementById("blogsTable");
        const rows = table.getElementsByTagName("tr");

        searchInput.addEventListener("input", function() {
            const query = this.value.trim().toLowerCase();

            for (let i = 1; i < rows.length; i++) {
                const titleCell = rows[i].cells[1]; // Title column
                const titleText = titleCell.textContent.toLowerCase();

                rows[i].classList.remove("row-highlight");

                if (query && titleText.includes(query)) {
                    rows[i].classList.add("row-highlight"); // highlight entire row
                }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['category_name']);
    if ($name != "") {
        if (mysqli_query($conn, "INSERT INTO category (category_name) VALUES ('$name')")) {
            header("Location: manage_categories.php?msg=Category+added+successfully");
            exit;
        } else {
            $error = "Error adding category.";
        }
    } else {
        $error = "Category name cannot be empty.";
    }
}
?>

<div class="container mt-4" style="max-width:500px;">
    <h3 class="mb-4">Add Category</h3>

    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error; ?></div><?php endif; ?>

    <form method="post" class="p-4 border rounded bg-white shadow-sm">
        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" name="category_name" class="form-control" required>
        </div>
        <button class="btn btn-success">Add Category</button>
        <a href="manage_categories.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include 'footer.php'; ?>
<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['brand_name']);

    if ($name != "") {
        $query = "INSERT INTO brand (brand_name) VALUES ('$name')";
        if (mysqli_query($conn, $query)) {
            header("Location: manage_brands.php?msg=Brand+added+successfully");
            exit;
        } else {
            $error = "Error adding brand.";
        }
    } else {
        $error = "Brand name cannot be empty.";
    }
}
?>

<div class="container mt-4" style="max-width:500px;">
    <h3 class="mb-4">Add Brand</h3>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>

    <form method="post" class="p-4 border rounded bg-white shadow-sm">
        <div class="mb-3">
            <label class="form-label">Brand Name</label>
            <input type="text" name="brand_name" class="form-control" required>
        </div>
        <button class="btn btn-success">Add Brand</button>
        <a href="manage_brands.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include 'footer.php'; ?>
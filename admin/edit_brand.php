<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

if (!isset($_GET['id'])) {
    header("Location: manage_brands.php");
    exit;
}

$id = $_GET['id'];
$brand = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM brand WHERE brand_id='$id'"));

if (!$brand) {
    header("Location: manage_brands.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['brand_name']);
    if ($name != "") {
        $query = "UPDATE brand SET brand_name='$name' WHERE brand_id='$id'";
        if (mysqli_query($conn, $query)) {
            header("Location: manage_brands.php?msg=Brand+updated+successfully");
            exit;
        } else {
            $error = "Error updating brand.";
        }
    } else {
        $error = "Brand name cannot be empty.";
    }
}
?>

<div class="container mt-4" style="max-width:500px;">
    <h3 class="mb-4">Edit Brand</h3>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>

    <form method="post" class="p-4 border rounded bg-white shadow-sm">
        <div class="mb-3">
            <label class="form-label">Brand Name</label>
            <input type="text" name="brand_name" value="<?= htmlspecialchars($brand['brand_name']); ?>" class="form-control" required>
        </div>
        <button class="btn btn-warning">Update Brand</button>
        <a href="manage_brands.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include 'footer.php'; ?>
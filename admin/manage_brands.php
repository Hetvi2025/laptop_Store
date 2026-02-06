<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

// Delete brand
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM brand WHERE brand_id='$id'");
    header("Location: manage_brands.php?msg=Brand+deleted+successfully");
    exit;
}

// Search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$sql = "SELECT * FROM brand";
if ($search != "") {
    $sql .= " WHERE brand_name LIKE '%$search%' OR brand_id LIKE '%$search%'";
}
$sql .= " ORDER BY brand_id";
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manage Brands</h3>
        <a href="add_brand.php" class="btn btn-primary">+ Add Brand</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success" id="success-alert"><?= htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>

    <!-- Search -->
    <form method="get" class="mb-3" style="max-width:350px;">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by ID or Name" value="<?= htmlspecialchars($search); ?>">
            <button class="btn btn-dark">Search</button>
        </div>
    </form>

    <!-- Table -->
    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Brand Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['brand_id']; ?></td>
                        <td><?= htmlspecialchars($row['brand_name']); ?></td>
                        <td>
                            <a href="edit_brand.php?id=<?= $row['brand_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="?delete=<?= $row['brand_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this brand?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">No brands found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
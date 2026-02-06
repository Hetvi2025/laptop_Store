<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM category WHERE category_id='$id'");
    header("Location: manage_categories.php?msg=Category+deleted+successfully");
    exit;
}

$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$sql = "SELECT * FROM category";
if ($search != "") {
    $sql .= " WHERE category_name LIKE '%$search%' OR category_id LIKE '%$search%'";
}
$sql .= " ORDER BY category_id";
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manage Categories</h3>
        <a href="add_category.php" class="btn btn-primary">+ Add Category</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success" id="success-alert"><?= htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>

    <form method="get" class="mb-3" style="max-width:350px;">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by ID or Name" value="<?= htmlspecialchars($search); ?>">
            <button class="btn btn-dark">Search</button>
        </div>
    </form>

    <table class="table table-bordered table-striped text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['category_id']; ?></td>
                        <td><?= htmlspecialchars($row['category_name']); ?></td>
                        <td>
                            <a href="edit_category.php?id=<?= $row['category_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="?delete=<?= $row['category_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">No categories found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
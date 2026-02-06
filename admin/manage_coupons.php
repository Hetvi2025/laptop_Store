<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

// Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM coupon WHERE coupon_id='$id'");
    header("Location: manage_coupons.php?msg=Coupon+deleted+successfully");
    exit;
}

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$sql = "SELECT * FROM coupon";
if ($search != "") {
    $sql .= " WHERE code LIKE '%$search%' 
              OR discount_percent LIKE '%$search%' 
              OR valid_till LIKE '%$search%'";
}
$sql .= " ORDER BY coupon_id";
$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>Manage Coupons</h3>
        <a href="add_coupon.php" class="btn btn-primary">+ Add Coupon</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success" id="success-alert"><?= htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>

    <form method="get" class="mb-3" style="max-width:400px;">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by code or discount" value="<?= htmlspecialchars($search); ?>">
            <button class="btn btn-dark">Search</button>
        </div>
    </form>

    <table class="table table-bordered table-striped text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Coupon Code</th>
                <th>Discount (%)</th>
                <th>Valid Till</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['coupon_id']; ?></td>
                        <td><?= htmlspecialchars($row['code']); ?></td>
                        <td><?= htmlspecialchars($row['discount_percent']); ?>%</td>
                        <td><?= htmlspecialchars($row['valid_till']); ?></td>
                        <td>
                            <a href="edit_coupon.php?id=<?= $row['coupon_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="?delete=<?= $row['coupon_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this coupon?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No coupons found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
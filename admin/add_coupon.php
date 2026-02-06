<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code = trim($_POST['code']);
    $discount = $_POST['discount_percent'];
    $valid_till = $_POST['valid_till'];

    // Check if coupon code already exists
    $check_stmt = $conn->prepare("SELECT coupon_id FROM coupon WHERE code = ?");
    $check_stmt->bind_param("s", $code);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $error = "Coupon code already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO coupon (code, discount_percent, valid_till) VALUES (?, ?, ?)");
        $stmt->bind_param("sds", $code, $discount, $valid_till);
        
        if ($stmt->execute()) {
            echo "<script>window.location.href='manage_coupons.php?msg=Coupon+added+successfully';</script>";
            exit;
        } else {
            $error = "Error adding coupon: " . $stmt->error;
        }
    }
}
?>

<div class="container mt-4" style="max-width:600px;">
    <h3 class="mb-4">Add Coupon</h3>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error; ?></div><?php endif; ?>

    <form method="post" class="p-4 border rounded bg-white shadow-sm">
        <label class="form-label">Coupon Code</label>
        <input type="text" name="code" class="form-control mb-3" required>

        <label class="form-label">Discount (%)</label>
        <input type="number" name="discount_percent" step="0.01" class="form-control mb-3" required>

        <label class="form-label">Valid Till</label>
        <input type="date" name="valid_till" class="form-control mb-3" required>

        <button class="btn btn-success">Add Coupon</button>
        <a href="manage_coupons.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include 'footer.php'; ?>
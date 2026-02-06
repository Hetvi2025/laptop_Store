<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

$id = $_GET['id'] ?? '';
if ($id == '') {
    header("Location: manage_coupons.php");
    exit;
}

$coupon = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM coupon WHERE coupon_id='$id'"));
if (!$coupon) {
    header("Location: manage_coupons.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code = trim($_POST['code']);
    $discount = $_POST['discount_percent'];
    $valid_till = $_POST['valid_till'];

    $sql = "UPDATE coupon SET 
            code='$code', 
            discount_percent='$discount', 
            valid_till='$valid_till'
            WHERE coupon_id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: manage_coupons.php?msg=Coupon+updated+successfully");
        exit;
    } else {
        $error = "Error updating coupon.";
    }
}
?>

<div class="container mt-4" style="max-width:600px;">
    <h3 class="mb-4">Edit Coupon</h3>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error; ?></div><?php endif; ?>

    <form method="post" class="p-4 border rounded bg-white shadow-sm">
        <label class="form-label">Coupon Code</label>
        <input type="text" name="code" value="<?= htmlspecialchars($coupon['code']); ?>" class="form-control mb-3" required>

        <label class="form-label">Discount (%)</label>
        <input type="number" name="discount_percent" value="<?= $coupon['discount_percent']; ?>" step="0.01" class="form-control mb-3" required>

        <label class="form-label">Valid Till</label>
        <input type="date" name="valid_till" value="<?= $coupon['valid_till']; ?>" class="form-control mb-3" required>

        <button class="btn btn-warning">Update Coupon</button>
        <a href="manage_coupons.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<?php include 'footer.php'; ?>
<?php
require 'auth_check.php';
require 'db.php';
include 'header.php';
include 'sidebar.php';

// 🔍 Search
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// ✅ Detect which column exists in `user` table
$user_column = 'name';
$check = mysqli_query($conn, "SHOW COLUMNS FROM user LIKE 'name'");
if (mysqli_num_rows($check) == 0) {
    $check = mysqli_query($conn, "SHOW COLUMNS FROM user LIKE 'username'");
    if (mysqli_num_rows($check) > 0) {
        $user_column = 'username';
    } else {
        $user_column = 'user_id'; // fallback if only ID exists
    }
}

// ✅ Join orders with user, laptop, and coupon
$sql = "SELECT 
            o.*, 
            u.$user_column AS user_name, 
            l.laptop_name, 
            c.code AS coupon_code
        FROM orders o
        JOIN user u ON o.user_id = u.user_id
        JOIN laptop l ON o.laptop_id = l.laptop_id
        LEFT JOIN coupon c ON o.coupon_id = c.coupon_id";

if ($search != "") {
    $sql .= " WHERE o.order_id LIKE '%$search%' 
              OR u.$user_column LIKE '%$search%' 
              OR l.laptop_name LIKE '%$search%' 
              OR c.code LIKE '%$search%' 
              OR o.payment_status LIKE '%$search%'";
}

$sql .= " ORDER BY o.order_id DESC";

$result = mysqli_query($conn, $sql);
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h3>Manage Orders</h3>
    </div>

    <form method="get" class="mb-3" style="max-width:400px;">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by user, laptop, or status" value="<?= htmlspecialchars($search); ?>">
            <button class="btn btn-dark">Search</button>
        </div>
    </form>

    <table class="table table-bordered table-striped text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>Order ID</th>
                <th>User</th>
                <th>Laptop</th>
                <th>Quantity</th>
                <th>Price (₹)</th>
                <th>Total (₹)</th>
                <th>Coupon</th>
                <th>Discount (₹)</th>
                <th>Payment Status</th>
                <th>Order Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['order_id']; ?></td>
                        <td><?= htmlspecialchars($row['user_name']); ?></td>
                        <td><?= htmlspecialchars($row['laptop_name']); ?></td>
                        <td><?= $row['quantity']; ?></td>
                        <td><?= number_format($row['price'], 2); ?></td>
                        <td><?= number_format($row['total_amount'], 2); ?></td>
                        <td><?= htmlspecialchars($row['coupon_code'] ?? '-'); ?></td>
                        <td><?= number_format($row['discount'], 2); ?></td>
                        <td><?= htmlspecialchars($row['payment_status']); ?></td>
                        <td><?= htmlspecialchars($row['order_date']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10">No orders found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>
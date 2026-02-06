<?php
session_start();
include_once('db_connect.php');
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$query = "
    SELECT o.*, l.laptop_name, l.image_path
    FROM orders o
    JOIN laptop l ON o.laptop_id = l.laptop_id
    WHERE o.user_id = ?
    ORDER BY o.order_date DESC";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container my-5">
    <h2 class="text-primary mb-4"><i class="bi bi-bag-check"></i> My Orders</h2>
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-hover shadow-sm align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><img src="<?= htmlspecialchars($row['image_path']) ?>" width="70"></td>
                        <td><?= htmlspecialchars($row['laptop_name']) ?></td>
                        <td><?= $row['quantity'] ?></td>
                        <td>₹<?= number_format($row['total_amount'], 2) ?></td>
                        <td><?= htmlspecialchars($row['payment_status']) ?></td>
                        <td><?= htmlspecialchars($row['order_date']) ?></td>
                        <td><span class="badge bg-success">Confirmed</span></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="text-center text-muted">No orders yet.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

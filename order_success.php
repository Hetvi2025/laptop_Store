<?php
session_start();
include_once('db_connect.php');
include 'layout.php';

// ----------- VALIDATION ------------ //
if (!isset($_GET['order_id'])) {
    header("Location: orders.php");
    exit;
}

$order_id = (int)$_GET['order_id'];

// ----------- GET ORDER DETAILS ------------ //
$query = "
    SELECT o.*, u.user_name, u.email, u.address, l.laptop_name
    FROM orders o
    JOIN user u ON o.user_id = u.user_id
    JOIN laptop l ON o.laptop_id = l.laptop_id
    WHERE o.order_id = ?
";

$stmt = $con->prepare($query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo "<div class='alert alert-danger'>Order not found.</div>";
    exit;
}

// ----------- CLEAR USER CART ------------ //
$clearCart = $con->prepare("DELETE FROM cart WHERE user_id = ?");
$clearCart->bind_param("i", $order['user_id']);
$clearCart->execute();
?>

<style>
@keyframes pop {
  0% { transform: scale(0.5); opacity: 0; }
  100% { transform: scale(1); opacity: 1; }
}
.bi-check-circle-fill {
  animation: pop 0.6s ease-in-out;
}

html, body { height: 100%; }
body { display: flex; flex-direction: column; margin: 0; }
main { flex: 1; }
</style>

<main>
<div class="container text-center my-5">
    <div class="mb-4">
        <div style="font-size:90px; color:#28a745;">
            <i class="bi bi-check-circle-fill"></i>
        </div>
        <h2 class="text-success fw-bold mt-3">Order Placed Successfully!</h2>
        <p class="text-muted">Thank you for shopping with LaptopStore!</p>
    </div>

    <div class="card shadow-sm mx-auto" style="max-width:600px;">
        <div class="card-body">
            <h5 class="card-title text-primary mb-3">
                <i class="bi bi-receipt"></i> Order Summary
            </h5>

            <p><strong>Order ID:</strong> #<?= htmlspecialchars($order['order_id']) ?></p>
            <p><strong>Product:</strong> <?= htmlspecialchars($order['laptop_name']) ?></p>
            <p><strong>Quantity:</strong> <?= htmlspecialchars($order['quantity']) ?></p>
            <p><strong>Total Amount:</strong> ₹<?= number_format($order['total_amount'], 2) ?></p>
            <p><strong>Payment:</strong> <?= htmlspecialchars($order['payment_status']) ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($order['address']) ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars($order['order_date']) ?></p>

            <a href="shop.php" class="btn btn-primary mt-3">Continue Shopping</a>
        </div>
    </div>
</div>
</main>

<?php include 'footer.php'; ?>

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
    SELECT o.*, l.laptop_name
    FROM orders o
    JOIN laptop l ON o.laptop_id = l.laptop_id
    WHERE o.user_id = ?
    ORDER BY o.order_date DESC
";

$stmt = $con->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container my-5">
    <h2 class="mb-4 text-primary"><i class="bi bi-bag-check"></i> My Orders</h2>

    <?php if ($result->num_rows > 0): ?>
        <div class="row g-4">

            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0" style="border-radius: 15px;">
                        
                        <div class="card-body">
                            <h5 class="card-title text-primary">
                                <i class="bi bi-laptop"></i> 
                                <?= htmlspecialchars($row['laptop_name']); ?>
                            </h5>

                            <p class="mb-1"><strong>Order ID:</strong> #<?= htmlspecialchars($row['order_id']); ?></p>
                            <p class="mb-1"><strong>Amount:</strong> ₹<?= number_format($row['total_amount'], 2); ?></p>
                            <p class="mb-1"><strong>Status:</strong> <?= htmlspecialchars($row['payment_status']); ?></p>
                            <p class="mb-1"><strong>Date:</strong> <?= htmlspecialchars($row['order_date']); ?></p>

                            <a href="order_success.php?order_id=<?= $row['order_id']; ?>" class="btn btn-outline-primary btn-sm mt-3">
                                View Details
                            </a>
                        </div>

                    </div>
                </div>
            <?php endwhile; ?>

        </div>
    <?php else: ?>
        <p class="text-center text-muted mt-5">You haven't placed any orders yet.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

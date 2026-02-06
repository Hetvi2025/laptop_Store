<?php
session_start();
include_once('db_connect.php');
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch cart items
$query = "
    SELECT c.cart_id, c.quantity, l.laptop_id, l.laptop_name, l.price, l.image_path
    FROM cart c
    JOIN laptop l ON c.laptop_id = l.laptop_id
    WHERE c.user_id = ?
";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<style>
html, body {
    height: 100%;
    margin: 0;
    padding: 0;
}

body {
    display: flex;
    flex-direction: column;
}

main {
    flex: 1;
}
</style>

<main>
<div class="container my-5">

    <h2 class="mb-4 text-primary"><i class="bi bi-cart3"></i> My Cart</h2>

    <!-- Session Message -->
    <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-<?php echo $_SESSION['msg_type']; ?> alert-dismissible fade show text-center">
            <?php echo $_SESSION['msg']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <form action="update_cart.php" method="POST">
            <table class="table table-hover shadow-sm align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $grandTotal = 0;

                // If coupon applied earlier
                $couponApplied = isset($_SESSION['final_price']) && isset($_SESSION['discount']);
                $discount = $_SESSION['discount'] ?? 0;

                while ($row = $result->fetch_assoc()):
                    $original_price = $row['price'];

                    if ($couponApplied) {
                        // Discounted price applied to ALL items
                        $final_price = $_SESSION['final_price'];
                    } else {
                        $final_price = $original_price;
                    }

                    $total = $final_price * $row['quantity'];
                    $grandTotal += $total;
                ?>
                    <tr>
                        <td><img src="admin/<?php echo $row['image_path']; ?>" width="80" class="rounded"></td>

                        <td><?php echo $row['laptop_name']; ?></td>

                        <!-- PRICE COLUMN -->
                        <td>
                            <?php if ($couponApplied): ?>
                                <span class="text-muted text-decoration-line-through">
                                    ₹<?php echo number_format($original_price, 2); ?>
                                </span><br>
                                <span class="text-success fw-bold">
                                    ₹<?php echo number_format($final_price, 2); ?>
                                </span>
                            <?php else: ?>
                                ₹<?php echo number_format($original_price, 2); ?>
                            <?php endif; ?>
                        </td>

                        <!-- QUANTITY -->
                        <td style="max-width: 130px;">
                            <div class="input-group input-group-sm">
                                <button name="action" value="decrease_<?php echo $row['cart_id']; ?>" class="btn btn-outline-secondary">-</button>

                                <input type="text" value="<?php echo $row['quantity']; ?>" class="form-control text-center" readonly>

                                <button name="action" value="increase_<?php echo $row['cart_id']; ?>" class="btn btn-outline-secondary">+</button>
                            </div>
                        </td>

                        <!-- TOTAL -->
                        <td>
                            <?php if ($couponApplied): ?>
                                <span class="text-muted text-decoration-line-through">
                                    ₹<?php echo number_format($original_price * $row['quantity'], 2); ?>
                                </span><br>
                                <span class="text-danger fw-bold">
                                    ₹<?php echo number_format($total, 2); ?>
                                </span>
                            <?php else: ?>
                                ₹<?php echo number_format($total, 2); ?>
                            <?php endif; ?>
                        </td>

                        <td>
                            <button name="action" value="remove_<?php echo $row['cart_id']; ?>" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> Remove
                            </button>
                        </td>
                    </tr>

                <?php endwhile; ?>
                </tbody>
            </table>
        </form>

        <!-- GRAND TOTAL SECTION -->
        <?php if ($couponApplied): ?>
            <h5 class="text-end text-muted">
                Original Total: ₹<?php echo number_format($grandTotal + $discount, 2); ?>
            </h5>
            <h5 class="text-end text-primary">
                Discount Applied: - ₹<?php echo number_format($discount, 2); ?>
            </h5>
            <h3 class="text-end text-success fw-bold">
                Final Total: ₹<?php echo number_format($grandTotal, 2); ?>
            </h3>
        <?php else: ?>
            <h3 class="text-end text-success fw-bold">
                Grand Total: ₹<?php echo number_format($grandTotal, 2); ?>
            </h3>
        <?php endif; ?>

        <div class="text-end mt-3">
            <a href="checkout.php" class="btn btn-primary btn-lg">Proceed to Checkout</a>
        </div>

    <?php else: ?>

        <div class="text-center my-5">
            <img src="images/empty_cart.png" width="180" class="mb-3">
            <h4 class="text-muted">Your cart is empty.</h4>
        </div>

    <?php endif; ?>
</div>
</main>

<?php include 'footer1.php'; ?>

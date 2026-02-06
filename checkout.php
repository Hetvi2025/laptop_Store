<?php
session_start();
include_once('db_connect.php');
include 'layout.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch user details
$user_stmt = $con->prepare("SELECT * FROM user WHERE user_id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();

// ✅ Fetch cart items
$cart_query = "
    SELECT c.cart_id, l.laptop_id, l.laptop_name, l.price, c.quantity, l.image_path
    FROM cart c
    JOIN laptop l ON c.laptop_id = l.laptop_id
    WHERE c.user_id = ?";
$stmt = $con->prepare($cart_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_result = $stmt->get_result();

if ($cart_result->num_rows === 0) {
    echo "<div class='container text-center my-5'>
            <h4 class='text-muted'>Your cart is empty.</h4>
            <a href='shop.php' class='btn btn-primary mt-3'>Shop Now</a>
          </div>";
    include 'footer1.php';
    exit;
}

// ✅ Calculate totals
$grand_total = 0;
$cart_items = [];
while ($row = $cart_result->fetch_assoc()) {
    $row['total'] = $row['price'] * $row['quantity'];
    $grand_total += $row['total'];
    $cart_items[] = $row;
}

// ⭐ COUPON LOGIC
$discount_amount = 0;
$final_total = $grand_total;
$coupon_msg = "";

if (isset($_POST['apply_coupon'])) {
    $code = trim($_POST['coupon_code']);
    $c_query = "SELECT * FROM coupon WHERE code = ? AND valid_till >= CURDATE()";
    $stmt = $con->prepare($c_query);
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $coupon = $res->fetch_assoc();
        $_SESSION['coupon_id'] = $coupon['coupon_id'];
        $_SESSION['discount_percent'] = $coupon['discount_percent'];
        $_SESSION['coupon_code'] = $coupon['code'];
        $coupon_msg = "<div class='alert alert-success mt-2'>Coupon '{$coupon['code']}' applied!</div>";
    } else {
        $coupon_msg = "<div class='alert alert-danger mt-2'>Invalid or expired coupon.</div>";
        unset($_SESSION['coupon_id']);
        unset($_SESSION['discount_percent']);
        unset($_SESSION['coupon_code']);
    }
}

if (isset($_POST['remove_coupon'])) {
    unset($_SESSION['coupon_id']);
    unset($_SESSION['discount_percent']);
    unset($_SESSION['coupon_code']);
    $coupon_msg = "<div class='alert alert-info mt-2'>Coupon removed.</div>";
}

if (isset($_SESSION['discount_percent'])) {
    $discount_amount = ($grand_total * $_SESSION['discount_percent']) / 100;
    $final_total = $grand_total - $discount_amount;
}
?>

<style>
.checkout-label { font-weight: 600; color: #333; }
.summary-item { background: #fafafa; border-radius: 6px; padding: 10px; margin-bottom: 8px; }
</style>

<div class="container my-5">
    <h2 class="text-primary mb-4">
        <i class="bi bi-cash-coin"></i> Checkout
    </h2>

    <div class="row g-4">

        <!-- Left: Billing Details -->
        <div class="col-md-7">
            <div class="card shadow-sm p-4 border-0">
                <h5 class="mb-3 text-secondary fw-bold">Billing Information</h5>

                <form action="place_order.php" method="POST">

                    <div class="mb-3">
                        <label class="form-label checkout-label">Full Name</label>
                        <input type="text" name="user_name" class="form-control" 
                               value="<?= htmlspecialchars($user['user_name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label checkout-label">Email</label>
                        <input type="email" name="email" class="form-control" 
                               value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label checkout-label">Phone</label>
                        <input type="text" name="phone" class="form-control" 
                               value="<?= htmlspecialchars($user['phone']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label checkout-label">Address</label>
                        <textarea name="address" class="form-control" rows="2" required>
<?= htmlspecialchars($user['address']) ?>
                        </textarea>
                    </div>

                    <h5 class="mt-4 text-secondary fw-bold">Payment Method</h5>

                    <!-- Removed CREDIT CARD Option -->
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="radio" name="payment_method" value="COD" id="cod" checked>
                        <label class="form-check-label" for="cod">
                            <i class="bi bi-truck"></i> Cash on Delivery (COD)
                        </label>
                    </div>

                    <div class="form-check mt-2">
                        <input class="form-check-input" type="radio" name="payment_method" value="UPI" id="upi">
                        <label class="form-check-label" for="upi">
                            <i class="bi bi-upc-scan"></i> UPI / Wallet Payment
                        </label>
                    </div>

                    <input type="hidden" name="total_amount" value="<?= $final_total ?>">

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="bi bi-bag-check"></i> Place Order
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <!-- Right: Order Summary -->
        <div class="col-md-5">
            <div class="card shadow-sm p-4 border-0">
                <h5 class="mb-3 text-secondary fw-bold">Order Summary</h5>

                <?php foreach ($cart_items as $item): ?>
                    <div class="summary-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= htmlspecialchars($item['laptop_name']) ?></strong><br>
                            <small class="text-muted">Qty: <?= $item['quantity'] ?></small>
                        </div>
                        <span class="fw-bold">₹<?= number_format($item['total'], 2) ?></span>
                    </div>
                <?php endforeach; ?>

                <hr>
                
                <!-- Coupon Section -->
                <div class="mb-3">
                    <form method="post" class="d-flex gap-2">
                        <input type="text" name="coupon_code" class="form-control" placeholder="Coupon Code" value="<?= $_SESSION['coupon_code'] ?? '' ?>">
                        <button name="apply_coupon" class="btn btn-outline-primary">Apply</button>
                        <?php if(isset($_SESSION['coupon_code'])): ?>
                            <button name="remove_coupon" class="btn btn-outline-danger">X</button>
                        <?php endif; ?>
                    </form>
                    <?= $coupon_msg; ?>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span>₹<?= number_format($grand_total, 2) ?></span>
                </div>

                <?php if ($discount_amount > 0): ?>
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>Discount (<?= $_SESSION['discount_percent'] ?>%):</span>
                        <span>- ₹<?= number_format($discount_amount, 2) ?></span>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between fw-bold fs-5 mt-2">
                    <span>Total Amount:</span>
                    <span class="text-primary">₹<?= number_format($final_total, 2) ?></span>
                </div>

            </div>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>

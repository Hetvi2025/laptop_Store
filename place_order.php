<?php
session_start();
include_once('db_connect.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$payment_method = $_POST['payment_method'];
$total_amount = $_POST['total_amount'];
$order_date = date('Y-m-d');

// ✅ Get cart items
$cart_query = "SELECT * FROM cart WHERE user_id = ?";
$stmt = $con->prepare($cart_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items = $stmt->get_result();

if ($cart_items->num_rows === 0) {
    echo "<script>alert('Your cart is empty!'); window.location='shop.php';</script>";
    exit;
}

// ✅ Insert order and store last order_id
$order_ids = [];

while ($item = $cart_items->fetch_assoc()) {
    $laptop_id = $item['laptop_id'];
    $qty = $item['quantity'];

    // Get price
    $price_stmt = $con->prepare("SELECT price FROM laptop WHERE laptop_id = ?");
    $price_stmt->bind_param("i", $laptop_id);
    $price_stmt->execute();
    $price_result = $price_stmt->get_result()->fetch_assoc();
    $price = $price_result['price'];

    $total = $price * $qty;
    $discount_amount = 0;
    $coupon_id = NULL;

    // Apply coupon if exists
    if (isset($_SESSION['discount_percent'])) {
        $discount_amount = ($total * $_SESSION['discount_percent']) / 100;
        $total -= $discount_amount;
        $coupon_id = $_SESSION['coupon_id'];
    }

    $insert_order = $con->prepare("INSERT INTO orders (user_id, laptop_id, quantity, price, total_amount, coupon_id, discount, payment_status, order_date)
                                   VALUES (?, ?, ?, ?, ?, ?, ?, 'Success', ?)");
    $insert_order->bind_param("iiiddids", $user_id, $laptop_id, $qty, $price, $total, $coupon_id, $discount_amount, $order_date);
    $insert_order->execute();

    $order_ids[] = $con->insert_id;
}

// Clear coupon session
unset($_SESSION['coupon_id']);
unset($_SESSION['discount_percent']);
unset($_SESSION['coupon_code']);

// ✅ Add payment entry
$order_id = end($order_ids);
$payment_insert = $con->prepare("INSERT INTO payment (order_id, payment_method, payment_date, amount, status)
                                 VALUES (?, ?, ?, ?, 'Success')");
$payment_insert->bind_param("issd", $order_id, $payment_method, $order_date, $total_amount);
$payment_insert->execute();

// ✅ Clear cart
$delete_cart = $con->prepare("DELETE FROM cart WHERE user_id = ?");
$delete_cart->bind_param("i", $user_id);
$delete_cart->execute();

// ✅ Redirect to success page
header("Location: order_success.php?order_id=" . $order_id);
exit;
?>

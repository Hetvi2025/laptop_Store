<?php
session_start();
include_once('db_connect.php');

if (!isset($_SESSION['user_id'])) {
    $_SESSION['msg_type'] = "danger";
    $_SESSION['msg'] = "Please login to add items to your cart.";
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$laptop_id = $_POST['laptop_id'] ?? null;
$quantity = $_POST['quantity'] ?? 1;

if (!$laptop_id || !is_numeric($laptop_id)) {
    $_SESSION['msg_type'] = "danger";
    $_SESSION['msg'] = "Invalid product!";
    header("Location: shop.php");
    exit;
}

// Check if laptop already in cart
$check = $con->prepare("SELECT * FROM cart WHERE user_id=? AND laptop_id=?");
$check->bind_param("ii", $user_id, $laptop_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    // Update quantity
    $update = $con->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id=? AND laptop_id=?");
    $update->bind_param("iii", $quantity, $user_id, $laptop_id);
    $update->execute();

    $_SESSION['msg_type'] = "success";
    $_SESSION['msg'] = "Quantity updated in your cart!";
} else {
    // Insert new
    $insert = $con->prepare("INSERT INTO cart (user_id, laptop_id, quantity) VALUES (?, ?, ?)");
    $insert->bind_param("iii", $user_id, $laptop_id, $quantity);
    $insert->execute();

    $_SESSION['msg_type'] = "success";
    $_SESSION['msg'] = "Item added to your cart!";
}

header("Location: cart.php");
exit;
?>

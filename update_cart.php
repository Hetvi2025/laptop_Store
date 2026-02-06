<?php
session_start();
include_once('db_connect.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if (preg_match('/(increase|decrease|remove)_(\d+)/', $action, $matches)) {
        $type = $matches[1];
        $cart_id = (int)$matches[2];

        // Fetch current quantity
        $stmt = $con->prepare("SELECT quantity FROM cart WHERE cart_id=? AND user_id=?");
        $stmt->bind_param("ii", $cart_id, $user_id);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            $quantity = $row['quantity'];

            if ($type === 'increase') {
                $quantity++;
                $update = $con->prepare("UPDATE cart SET quantity=? WHERE cart_id=? AND user_id=?");
                $update->bind_param("iii", $quantity, $cart_id, $user_id);
                $update->execute();
            } elseif ($type === 'decrease') {
                if ($quantity > 1) {
                    $quantity--;
                    $update = $con->prepare("UPDATE cart SET quantity=? WHERE cart_id=? AND user_id=?");
                    $update->bind_param("iii", $quantity, $cart_id, $user_id);
                    $update->execute();
                } else {
                    $del = $con->prepare("DELETE FROM cart WHERE cart_id=? AND user_id=?");
                    $del->bind_param("ii", $cart_id, $user_id);
                    $del->execute();
                }
            } elseif ($type === 'remove') {
                $del = $con->prepare("DELETE FROM cart WHERE cart_id=? AND user_id=?");
                $del->bind_param("ii", $cart_id, $user_id);
                $del->execute();
            }
        }
    }
}

header("Location: cart.php");
exit;
?>

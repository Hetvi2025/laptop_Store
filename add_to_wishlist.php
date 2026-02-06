<?php
session_start();
include_once('db_connect.php');

function showMessage($type, $msg, $redirect) {
    echo "
    <html>
    <head>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
        <style>
            body {
                background: #f8f9fa;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
            }
            .msg-box {
                width: 400px;
                text-align: center;
                padding: 20px;
            }
        </style>
    </head>
    <body>
        <div class='msg-box'>
            <div class='alert alert-$type shadow'>
                $msg <br><br>
                <small>Redirecting...</small>
            </div>
        </div>

        <script>
            setTimeout(function(){
                window.location = '$redirect';
            }, 1500);
        </script>
    </body>
    </html>
    ";
    exit;
}

if (!isset($_SESSION['user_id'])) {
    showMessage('warning', 'Please login to add items to your wishlist.', 'login.php');
}

$user_id = $_SESSION['user_id'];
$laptop_id = $_POST['laptop_id'] ?? null;

if (!$laptop_id || !is_numeric($laptop_id)) {
    showMessage('danger', 'Invalid product!', 'shop.php');
}

// Check for duplicate
$check = $con->prepare("SELECT * FROM wishlist WHERE user_id=? AND laptop_id=?");
$check->bind_param("ii", $user_id, $laptop_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    showMessage('info', 'Item is already in your wishlist.', 'wishlist.php');
}

// Add new wishlist item
$insert = $con->prepare("INSERT INTO wishlist (user_id, laptop_id) VALUES (?, ?)");
$insert->bind_param("ii", $user_id, $laptop_id);
$insert->execute();

showMessage('success', 'Item added to wishlist successfully!', 'wishlist.php');
?>

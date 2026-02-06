<?php
session_start();
include_once('db_connect.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$laptop_id = $_POST['laptop_id'] ?? null;
$rating = $_POST['rating'] ?? null;
$review_text = trim($_POST['review_text'] ?? '');

function showMessage($type, $message, $redirect = "") {
    echo "
    <div style='max-width:600px;margin:50px auto;'>
        <div class='alert alert-$type text-center' style='font-size:18px;'>
            $message
        </div>
    </div>
    ";

    if ($redirect != "") {
        echo "<script>setTimeout(function(){ window.location='$redirect'; }, 2000);</script>";
    }
    exit;
}

// Validate fields
if (!$laptop_id || !$rating || empty($review_text)) {
    showMessage("warning", "Please complete all fields!", "laptop_detail.php?id=$laptop_id");
}

// Check if already reviewed
$check = $con->prepare("SELECT * FROM review WHERE user_id=? AND laptop_id=?");
$check->bind_param("ii", $user_id, $laptop_id);
$check->execute();
$res = $check->get_result();

if ($res->num_rows > 0) {
    showMessage("danger", "You have already reviewed this laptop!", "laptop_detail.php?id=$laptop_id");
}

// Insert review
$date = date('Y-m-d');
$stmt = $con->prepare("INSERT INTO review (laptop_id, user_id, rating, review_text, review_date)
                       VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("iiiss", $laptop_id, $user_id, $rating, $review_text, $date);
$stmt->execute();

showMessage("success", "Thank you for your review!", "laptop_detail.php?id=$laptop_id");
?>

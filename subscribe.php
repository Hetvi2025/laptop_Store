<?php
include 'db_connect.php'; // your DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.php?msg=invalid_email");
        exit;
    }

    // Check if email already exists
    $stmt = $con->prepare("SELECT id FROM subscribers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        header("Location: index.php?msg=exists");
        exit;
    }

    // Insert new email
    $insert = $con->prepare("INSERT INTO subscribers (email) VALUES (?)");
    $insert->bind_param("s", $email);

    if ($insert->execute()) {
        header("Location: index.php?msg=subscribed");
    } else {
        header("Location: index.php?msg=failed");
    }
    exit;
}

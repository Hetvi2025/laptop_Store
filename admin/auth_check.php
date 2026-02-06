<?php
// auth_check.php - protect admin pages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_email'])) {
    header("Location: login.php");
    exit();
}

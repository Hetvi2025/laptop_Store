<?php
// db.php - Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "laptop_store";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>

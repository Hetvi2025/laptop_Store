<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "laptop_store";

// ✅ Create connection and name it $con
$con = new mysqli($servername, $username, $password, $database);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

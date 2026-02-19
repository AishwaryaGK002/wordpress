<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "restaurant_db";
$port = 3307;   // VERY IMPORTANT

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>

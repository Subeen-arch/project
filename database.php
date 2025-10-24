<?php
$host = "localhost";
$user = "root";
$password = "#Subin000";  // default XAMPP MySQL password is empty
$dbname = "sportghar";

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
}
?>

<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.html");
    exit;
}
include "database.php";

if(isset($_POST['product_id'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];

    // Check if already in cart
    $check = mysqli_query($conn, "SELECT * FROM cart_items WHERE user_id='$user_id' AND product_id='$product_id'");
    if(mysqli_num_rows($check) > 0){
        mysqli_query($conn, "UPDATE cart_items SET quantity = quantity + 1 WHERE user_id='$user_id' AND product_id='$product_id'");
    } else {
        mysqli_query($conn, "INSERT INTO cart_items (user_id, product_id, quantity) VALUES ('$user_id', '$product_id', 1)");
    }

    // Redirect back to dashboard
    header("Location: dashboard.php");
    exit;
} else {
    echo "No product selected.";
}
?>

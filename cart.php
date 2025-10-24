<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.html");
    exit;
}
include "database.php";
$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cart - SportGhar</title>
<link rel="stylesheet" href="../styles.css">
</head>
<body>
<header class="header">
    <div class="logo">SportGhar</div>
    <nav class="navbar">
        <a href="../index.html">Home</a>
        <a href="dashboard.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="container">
<h1>Your Cart</h1>
<table class="cart-table">
<tr>
    <th>Product</th>
    <th>Price</th>
    <th>Quantity</th>
    <th>Total</th>
</tr>
<?php
$cart = mysqli_query($conn, "SELECT c.quantity, p.name, p.price FROM cart_items c JOIN products p ON c.product_id=p.id WHERE c.user_id='$user_id'");
$total_price = 0;
while($item = mysqli_fetch_assoc($cart)) {
    $subtotal = $item['price'] * $item['quantity'];
    $total_price += $subtotal;
    echo '<tr>
        <td>'.$item['name'].'</td>
        <td>₹ '.$item['price'].'</td>
        <td>'.$item['quantity'].'</td>
        <td>₹ '.$subtotal.'</td>
    </tr>';
}
echo '<tr><td colspan="3"><strong>Total</strong></td><td>₹ '.$total_price.'</td></tr>';
?>
</table>
</main>
</body>
</html>

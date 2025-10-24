<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../login.html");
    exit;
}
include "database.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - SportGhar</title>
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
    <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
    <p>This is your dashboard. Browse products, add to cart, and enjoy shopping.</p>

    <section class="product-grid">
    <?php
    $products = mysqli_query($conn, "SELECT * FROM products");
    while($row = mysqli_fetch_assoc($products)) {
        echo '
        <article class="product-card">
            <img src="'.$row['image'].'" alt="'.$row['name'].'">
            <h3>'.$row['name'].'</h3>
            <p class="price">₹ '.$row['price'].'</p>
            <div class="card-actions">
                <form method="post" action="add_to_cart.php">
                    <input type="hidden" name="product_id" value="'.$row['id'].'">
                    <button type="submit">Add to Cart</button>
                </form>
            </div>
        </article>';
    }
    ?>
    </section>
</main>
</body>
</html>

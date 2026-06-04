<?php
session_start();
require "config/db.php";

$products = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>E-Commerce JustWear</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h1>JustWear</h1>
<p>Selamat datang di toko kami!</p>

<a href="cart.php">Keranjang (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)</a>
|
<a href="login.php">Login</a>
|
<a href="register.php">Register</a>

<div class="products">
    <?php while ($p = $products->fetch_assoc()): ?>
        <div class="product-card">
            <img src="uploads/<?= $p['image'] ?>" class="product-img">
            <h3><?= $p['name'] ?></h3>
            <p>Rp <?= number_format($p['price']) ?></p>
            <a href="product.php?id=<?= $p['id'] ?>" class="btn">Lihat Produk</a>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>

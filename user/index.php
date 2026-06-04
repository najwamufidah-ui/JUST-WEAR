<?php
session_start();
require "../config/db.php";

// Ambil produk
$products = $con->query("SELECT * FROM products");

// Hitung item keranjang
$total_cart = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $c) {
        $total_cart += $c['qty'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>JW by Najwa</title>

    <!-- Perbaikan path CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h1>JUST WEAR</h1>
<p>Selamat datang di toko kami!</p>

<!-- Tombol Keranjang -->
<a href="cart.php" class="btn btn-primary">Keranjang (<?= $total_cart ?>)</a>


<div class="products">
    <?php while ($p = $products->fetch_assoc()): ?>
        <div class="product-card">
            <!-- perbaikan path gambar -->
            <img src="../uploads/<?= $p['image'] ?>" class="product-img">
            
            <h3><?= $p['name'] ?></h3>
            <p>Rp <?= number_format($p['price']) ?></p>

            <a href="product.php?id=<?= $p['id'] ?>" class="btn">Lihat Produk</a>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>

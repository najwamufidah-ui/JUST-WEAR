<?php
session_start();
require "../config/db.php";

$id = $_GET['id'];
$product = $con->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if (!$product) {
    echo "Produk tidak ditemukan!";
    exit;
}

// ADD TO CART
if (isset($_POST['add_to_cart'])) {
    $_SESSION['cart'][$id] = [
        "name" => $product['name'],
        "image" => $product['image'],
        "price" => $product['price'],
        "qty" => $_POST['qty']
    ];
    header("Location: cart.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $product['name'] ?></title>
    <!-- Perbaikan path CSS agar sesuai dengan index.php -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<a href="index.php">Kembali</a>

<div class="product-detail">
    <!-- Perbaikan path gambar agar sesuai dengan index.php -->
    <img src="../uploads/<?= $product['image'] ?>" class="detail-img">
    <h2><?= $product['name'] ?></h2>
    <p>Harga: Rp <?= number_format($product['price']) ?></p>

    <form method="POST">
        <label>Jumlah:</label><br>
        <input type="number" name="qty" value="1" min="1" required><br><br>
        <button type="submit" name="add_to_cart" class="btn">Masukkan ke Keranjang</button>
    </form>
</div>

</body>
</html>

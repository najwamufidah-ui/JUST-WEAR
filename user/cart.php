<?php
session_start();
require "../config/db.php";

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keranjang</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>Keranjang Belanja</h2>
<a href="index.php">Kembali</a>

<?php if (empty($cart)): ?>
    <p>Keranjang kosong</p>
<?php else: ?>

<table border="1" cellpadding="10">
    <tr>
        <th>Produk</th>
        <th>Qty</th>
        <th>Harga</th>
        <th>Total</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($cart as $id => $item): 
        $subtotal = $item['qty'] * $item['price'];
        $total += $subtotal;
    ?>
    <tr>
        <td><?= $item['name'] ?></td>
        <td><?= $item['qty'] ?></td>
        <td><?= number_format($item['price']) ?></td>
        <td><?= number_format($subtotal) ?></td>
        <td><a href="cart.php?remove=<?= $id ?>">Hapus</a></td>
    </tr>
    <?php endforeach; ?>

</table>

<h3>Total Belanja: Rp <?= number_format($total) ?></h3>

<a href="checkout.php" class="btn">Lanjut ke Pembayaran</a>

<?php endif; ?>

</body>
</html>

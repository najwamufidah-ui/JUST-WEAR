<?php
include "config.php";

if (!isset($_GET['id'])) {
    echo "Produk tidak ditemukan.";
    exit;
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM products WHERE id = $id");

if ($result->num_rows == 0) {
    echo "Produk tidak ditemukan.";
    exit;
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $product['name']; ?></title>
</head>
<body>

<h2><?php echo $product['name']; ?></h2>

<img src="uploads/<?php echo $product['image']; ?>" width="250">

<p>Harga: Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></p>
<p>Deskripsi: <?php echo $product['description']; ?></p>

<a href="index.php">Kembali</a>

</body>
</html>

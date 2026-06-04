<?php
session_start();
require "../config/db.php";

// Cek apakah user adalah admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== "admin") {
    header("Location: ../login.php");
    exit;
}

// Query data dashboard
$product_count = $con->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$order_count   = $con->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <!-- Link CSS -->
    <link rel="stylesheet" href="../assets/css/style.css"> <!-- pastikan file style.css ada di folder yang sama -->
</head>
<body>
    <h2>Dashboard Admin</h2>

    <p>Total Produk: <?= $product_count ?></p>
    <p>Total Pesanan: <?= $order_count ?></p>

    <a href="products.php">Kelola Produk</a> |
    <a href="orders.php">Kelola Pesanan</a> |
    <a href="../logout.php">Logout</a>
</body>
</html>
